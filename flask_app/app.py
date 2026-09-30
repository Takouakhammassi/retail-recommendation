# -*- coding: utf-8 -*-
"""
API Flask du Chatbot Ventes.
Contrat attendu par ChatbotController.php (Symfony) :
    POST /chat   body: {"message": "..."}   ->   {"response": "..."}

Lancement local :
    pip install -r requirements.txt
    python app.py
    (démarre sur http://localhost:5005)
"""

from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd
import torch
import os
import pickle
from sentence_transformers import SentenceTransformer, util

app = Flask(__name__)
CORS(app)  # autorise les appels depuis Symfony (autre port)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODELS_DIR = os.path.join(BASE_DIR, "models")
DATA_DIR = os.path.join(BASE_DIR, "data")

SEUIL_CONFIANCE = 0.5

# ============================================================
# Chargement du modèle et des données (une seule fois, au démarrage)
# ============================================================
print("⏳ Chargement du modèle SentenceTransformer multilingue...")
model = SentenceTransformer('paraphrase-multilingual-MiniLM-L12-v2')

print("⏳ Chargement des embeddings FAQ...")
faq_data = torch.load(os.path.join(MODELS_DIR, "faq_data.pt"), weights_only=False)
faq_questions = faq_data["questions"]
faq_intents = faq_data["intents"]
faq_embeddings = faq_data["embeddings"]

print("⏳ Chargement des données de ventes (Excel)...")
# On relit directement les fichiers Excel nettoyés plutôt que des .pkl :
# le format pickle de pandas dépend de la version installée (StringDtype a changé
# entre pandas 2.x et 3.x), donc un .pkl généré ailleurs peut échouer au chargement.
# Excel n'a pas ce problème.
produits_df = pd.read_excel(os.path.join(DATA_DIR, "produits_clean.xlsx"))
ventes_df = pd.read_excel(os.path.join(DATA_DIR, "ventes_clean.xlsx"))
magasins_df = pd.read_excel(os.path.join(DATA_DIR, "magasins_clean.xlsx"))
clients_df = pd.read_excel(os.path.join(DATA_DIR, "clients_clean.xlsx"))
feedback_df = pd.read_excel(os.path.join(DATA_DIR, "feedbacks_clean.xlsx"))

print(f"✅ Prêt : {len(faq_questions)} questions FAQ, {len(produits_df)} produits, {len(ventes_df)} ventes, "
      f"{len(clients_df)} clients, {len(feedback_df)} avis.")

# Le nom de la colonne prix dépend de la méthode de nettoyage utilisée
# (colonne "Prix_EUR" séparée, ou "Prix" écrasé directement en place) : on détecte les deux.
PRIX_COL = "Prix_EUR" if "Prix_EUR" in produits_df.columns else "Prix"
print(f"ℹ️  Colonne de prix détectée : {PRIX_COL}")

# ============================================================
# Modèle d'analyse de sentiment (CamemBERT fine-tuné, généré par
# SentimentAnalysis_FineTuning.ipynb). Chargement tolérant : si le modèle
# n'est pas encore téléchargé, cette fonctionnalité reste désactivée sans
# empêcher le reste de l'API (chat) de fonctionner.
# ============================================================
SENTIMENT_MODEL_DIR = os.path.join(MODELS_DIR, "sentiment_camembert_finetune")
SEUIL_CONFIANCE_SENTIMENT = 0.65
SENTIMENT_ENABLED = False

try:
    from transformers import AutoTokenizer, AutoModelForSequenceClassification
    import torch.nn.functional as F

    if os.path.isdir(SENTIMENT_MODEL_DIR):
        print("⏳ Chargement du modèle de sentiment (CamemBERT fine-tuné)...")
        sentiment_tokenizer = AutoTokenizer.from_pretrained(SENTIMENT_MODEL_DIR)
        sentiment_model = AutoModelForSequenceClassification.from_pretrained(SENTIMENT_MODEL_DIR)
        sentiment_model.eval()
        SENTIMENT_ENABLED = True
        print("✅ Modèle de sentiment chargé.")
    else:
        print(f"⚠️  Dossier {SENTIMENT_MODEL_DIR} introuvable — analyse de sentiment désactivée.")
        print("   Exécutez SentimentAnalysis_FineTuning.ipynb puis placez le modèle dans ce dossier.")
except Exception as e:
    print(f"⚠️  Impossible de charger le modèle de sentiment ({e}) — fonctionnalité désactivée.")


def predire_sentiment(texte: str):
    """Renvoie (sentiment, confiance). Nécessite SENTIMENT_ENABLED=True."""
    encoding = sentiment_tokenizer(
        str(texte)[:512], truncation=True, padding="max_length", max_length=128, return_tensors="pt"
    )
    with torch.no_grad():
        outputs = sentiment_model(**encoding)
        probs = F.softmax(outputs.logits, dim=1)[0]

    proba_negatif, proba_positif = probs[0].item(), probs[1].item()
    confiance = max(proba_negatif, proba_positif)

    if confiance < SEUIL_CONFIANCE_SENTIMENT:
        sentiment = "neutre"
    else:
        sentiment = "positif" if proba_positif > proba_negatif else "négatif"

    return sentiment, round(confiance, 3)


# Pré-calcul du sentiment de tous les avis existants (fichier Excel historique)
# au démarrage (évite de ré-analyser à chaque requête — ces avis-là ne changent pas).
if SENTIMENT_ENABLED and len(feedback_df) > 0:
    print("⏳ Analyse de sentiment des avis existants...")
    resultats = feedback_df["Commentaire"].fillna("").apply(predire_sentiment)
    feedback_df["sentiment"] = resultats.apply(lambda x: x[0])
    feedback_df["sentiment_confiance"] = resultats.apply(lambda x: x[1])
    print("✅ Sentiment pré-calculé pour", len(feedback_df), "avis.")

# ============================================================
# Connexion directe à la base MySQL (même base que Symfony) pour lire les
# avis déposés en direct dans l'application — permet de recalculer les
# scores qualité/sentiment automatiquement, à chaque requête, sans jamais
# avoir besoin de relancer Flask ni de toucher au code. C'est ce qui rend
# la fonctionnalité utilisable par un utilisateur final non technique.
#
# ⚠️ Remplacez DATABASE_URL_FLASK par la valeur de votre DATABASE_URL
# Symfony (fichier symfony_project/.env.local), juste convertie au format
# SQLAlchemy (retirez le "?serverVersion=..." final, gardez le reste).
# ============================================================
from sqlalchemy import create_engine, text

DATABASE_URL_FLASK = "mysql+pymysql://root:@127.0.0.1:3306/chatbot_ventes"
db_engine = None
try:
    db_engine = create_engine(DATABASE_URL_FLASK)
    with db_engine.connect() as conn:
        conn.execute(text("SELECT 1"))
    print("✅ Connexion MySQL établie — les avis en direct seront pris en compte automatiquement.")
except Exception as e:
    print(f"⚠️  Connexion MySQL impossible ({e}) — seuls les avis historiques (Excel) seront utilisés.")
    db_engine = None


def charger_avis_live():
    """Lit la table `avis` (créée par Symfony/Doctrine) directement dans MySQL."""
    if db_engine is None:
        return pd.DataFrame(columns=['produit_id', 'note', 'sentiment'])
    try:
        query = "SELECT produit_id, note, sentiment FROM avis WHERE sentiment IS NOT NULL"
        return pd.read_sql(query, db_engine)
    except Exception as e:
        print(f"⚠️  Lecture des avis en direct impossible ({e})")
        return pd.DataFrame(columns=['produit_id', 'note', 'sentiment'])


def scores_produits_temps_reel():
    """Fusionne avis historiques (Excel, déjà en mémoire) + avis en direct
    (MySQL) -> recalcul complet à chaque appel. C'est CETTE fonction qui rend
    tout automatique : aucune intervention humaine nécessaire pour que les
    nouveaux avis comptent, ni dans les recommandations ni dans le chatbot."""
    historique = pd.DataFrame(columns=['produit_id', 'note', 'sentiment'])
    if SENTIMENT_ENABLED and 'sentiment' in feedback_df.columns:
        historique = feedback_df[['Produit_ID', 'Note', 'sentiment']].rename(
            columns={'Produit_ID': 'produit_id', 'Note': 'note'}
        )

    live = charger_avis_live()
    tous = pd.concat([historique, live], ignore_index=True).dropna(subset=['sentiment'])

    if tous.empty:
        return pd.Series(dtype=float, name='score_qualite'), pd.Series(dtype=float, name='score_sentiment')

    agg = tous.groupby('produit_id').agg(note_moyenne=('note', 'mean'), nb_avis=('note', 'count'))
    C = agg['note_moyenne'].mean()
    m = agg['nb_avis'].quantile(0.5) or 1
    agg['score_qualite'] = agg.apply(
        lambda r: ((r['nb_avis'] / (r['nb_avis'] + m)) * r['note_moyenne'] + (m / (r['nb_avis'] + m)) * C) / 5,
        axis=1,
    )

    sentiment_num = tous['sentiment'].map({'positif': 1.0, 'neutre': 0.5, 'négatif': 0.0})
    score_sentiment = tous.assign(sentiment_num=sentiment_num).groupby('produit_id')['sentiment_num'].mean()

    return agg['score_qualite'].rename('score_qualite'), score_sentiment.rename('score_sentiment')


# ============================================================
# Système de recommandation (artefacts générés par
# Systeme_Recommandation_Ventes.ipynb). Chargement tolérant, comme pour le
# sentiment : si absent, la fonctionnalité se désactive proprement.
# Seuls le vecteur de similarité (vectorizer/tfidf_matrix) viennent de ce
# fichier — les scores qualité/sentiment, eux, sont maintenant recalculés en
# direct par scores_produits_temps_reel() ci-dessus.
# ============================================================
RECO_ARTEFACTS_PATH = os.path.join(MODELS_DIR, "recommandation_artefacts.pkl")
RECO_ENABLED = False

try:
    if os.path.isfile(RECO_ARTEFACTS_PATH):
        with open(RECO_ARTEFACTS_PATH, "rb") as f:
            reco_artefacts = pickle.load(f)
        reco_vectorizer = reco_artefacts["vectorizer"]
        reco_tfidf_matrix = reco_artefacts["tfidf_matrix"]
        reco_id_to_row = reco_artefacts["id_to_row"]
        RECO_ALPHA = reco_artefacts["alpha"]
        RECO_BETA = reco_artefacts["beta"]
        RECO_GAMMA = reco_artefacts["gamma"]
        RECO_ENABLED = True
        print(f"✅ Artefacts de recommandation chargés ({reco_tfidf_matrix.shape[0]} produits).")
    else:
        print(f"⚠️  {RECO_ARTEFACTS_PATH} introuvable — recommandations désactivées.")
        print("   Exécutez Systeme_Recommandation_Ventes.ipynb puis placez le fichier dans ce dossier.")
except Exception as e:
    print(f"⚠️  Impossible de charger les artefacts de recommandation ({e}) — fonctionnalité désactivée.")


def calculer_recommandations(produits_interet_ids, top_n=5):
    """
    produits_interet_ids : liste d'ID produits représentant le profil de la personne
    (ex: produits sur lesquels elle a laissé un avis). Si vide, on retourne le
    classement 'meilleurs produits' (cold start) plutôt qu'une liste vide.
    """
    import numpy as np
    from sklearn.metrics.pairwise import cosine_similarity

    score_qualite_live, score_sentiment_live = scores_produits_temps_reel()

    df = produits_df.copy()
    df = df.merge(score_qualite_live, left_on='Produit_ID', right_index=True, how='left')
    df = df.merge(score_sentiment_live, left_on='Produit_ID', right_index=True, how='left')
    df['score_qualite'] = df['score_qualite'].fillna(0.5)
    df['score_sentiment'] = df['score_sentiment'].fillna(0.5)

    lignes = [reco_id_to_row[pid] for pid in produits_interet_ids if pid in reco_id_to_row]

    if not lignes:
        # Cold start : pas de profil exploitable -> meilleurs produits toutes catégories
        df['score_final'] = RECO_BETA * df['score_qualite'] + RECO_GAMMA * df['score_sentiment']
        df = df.sort_values('score_final', ascending=False).head(top_n)
        return df[['Produit_ID', 'Nom_Produit', 'Catégorie', PRIX_COL, 'score_qualite', 'score_sentiment', 'score_final']].to_dict(orient='records')

    profil = np.asarray(reco_tfidf_matrix[lignes].mean(axis=0))
    similarites = cosine_similarity(profil, reco_tfidf_matrix)[0]
    df['similarite'] = similarites

    min_s, max_s = df['similarite'].min(), df['similarite'].max()
    if max_s > min_s:
        df['similarite'] = (df['similarite'] - min_s) / (max_s - min_s)

    df['score_final'] = (
        RECO_ALPHA * df['similarite'] + RECO_BETA * df['score_qualite'] + RECO_GAMMA * df['score_sentiment']
    )

    df = df[~df['Produit_ID'].isin(produits_interet_ids)]  # ne pas re-recommander ce qu'on connaît déjà
    df = df.sort_values('score_final', ascending=False).head(top_n)

    return df[['Produit_ID', 'Nom_Produit', 'Catégorie', PRIX_COL, 'similarite', 'score_qualite', 'score_sentiment', 'score_final']].to_dict(orient='records')


# ============================================================
# Fonctions de réponse dynamiques (identiques au notebook de modélisation)
# ============================================================
def rep_prix_produit(text):
    for _, row in produits_df.iterrows():
        if row['Nom_Produit'].lower() in text:
            return f"Le prix de {row['Nom_Produit']} est de {row[PRIX_COL]:.2f} €."
    return "Je n'ai pas trouvé ce produit, pouvez-vous préciser son nom exact ?"


def rep_produit_moins_cher(text):
    row = produits_df.loc[produits_df[PRIX_COL].idxmin()]
    return f"Le produit le moins cher est {row['Nom_Produit']} ({row['Catégorie']}) à {row[PRIX_COL]:.2f} €."


def rep_produit_plus_cher(text):
    row = produits_df.loc[produits_df[PRIX_COL].idxmax()]
    return f"Le produit le plus cher est {row['Nom_Produit']} ({row['Catégorie']}) à {row[PRIX_COL]:.2f} €."


def rep_categories_disponibles(text):
    cats = sorted(produits_df['Catégorie'].unique())
    return "Nos catégories de produits sont : " + ", ".join(cats) + "."


def rep_produits_categorie(text):
    for cat in produits_df['Catégorie'].unique():
        if cat.lower() in text:
            noms = produits_df[produits_df['Catégorie'] == cat]['Nom_Produit'].head(5).tolist()
            return f"Voici quelques produits de la catégorie {cat} : " + ", ".join(noms) + "."
    return "Quelle catégorie vous intéresse ? (Informatique, Jeux, Électronique, Accessoires, Maison...)"


def rep_produit_plus_vendu(text):
    ventes_par_produit = ventes_df.groupby('Nom_Produit')['Quantite'].sum()
    top = ventes_par_produit.idxmax()
    qte = ventes_par_produit.max()
    return f"Notre produit le plus vendu est {top}, avec {qte} unités vendues."


def rep_meilleurs_produits(text):
    score_qualite_live, _ = scores_produits_temps_reel()
    if score_qualite_live.empty:
        return "Pas encore assez d'avis pour établir un classement fiable."
    df = produits_df.merge(score_qualite_live, left_on='Produit_ID', right_index=True, how='inner')
    top3 = df.sort_values('score_qualite', ascending=False).head(3)
    liste = ", ".join(top3['Nom_Produit'].tolist())
    return f"Nos produits les mieux notés en ce moment (note fiable, avis historiques + avis déposés dans l'app) sont : {liste}."


def rep_magasins_disponibles(text):
    villes = sorted(magasins_df['Ville'].unique())
    return f"Nous avons {len(magasins_df)} magasins, situés à : " + ", ".join(villes) + "."


def rep_meilleur_magasin(text):
    ca_par_magasin = ventes_df.groupby('Nom_Magasin')['Montant_Vente'].sum()
    top = ca_par_magasin.idxmax()
    ca = ca_par_magasin.max()
    return f"Notre magasin le plus performant est {top}, avec {ca:,.0f} € de chiffre d'affaires."


def rep_remise_disponible(text):
    moy = ventes_df['Remise'].mean() * 100
    maxi = ventes_df['Remise'].max() * 100
    return f"La remise moyenne appliquée est de {moy:.1f} %, avec des promotions allant jusqu'à {maxi:.0f} %."


def rep_marque_produit(text):
    for m in produits_df['Marque'].unique():
        if m.lower() in text:
            noms = produits_df[produits_df['Marque'] == m]['Nom_Produit'].head(5).tolist()
            return f"Voici nos produits de la marque {m} : " + ", ".join(noms) + "."
    marques = sorted(produits_df['Marque'].unique())[:10]
    return "Parmi nos marques disponibles : " + ", ".join(marques) + "..."


def rep_note_produit(text):
    score_qualite_live, score_sentiment_live = scores_produits_temps_reel()
    for _, row in produits_df.iterrows():
        if row['Nom_Produit'].lower() in text:
            pid = row['Produit_ID']
            if pid not in score_qualite_live.index:
                return f"Nous n'avons pas encore d'avis clients sur {row['Nom_Produit']}."

            note_5 = score_qualite_live[pid] * 5
            base = f"{row['Nom_Produit']} a une note (fiable, incluant les avis en direct) de {note_5:.1f}/5."

            if pid in score_sentiment_live.index:
                pct_positif = score_sentiment_live[pid] * 100
                if pct_positif >= 60:
                    base += f" Le ton des commentaires est majoritairement positif ({pct_positif:.0f}%)."
                elif pct_positif <= 40:
                    base += f" Le ton des commentaires est majoritairement négatif ({100 - pct_positif:.0f}%)."
                else:
                    base += " Les avis sont partagés, sans tendance nette."
            return base
    return "De quel produit parlez-vous ? Précisez son nom exact."


def rep_profil_clients(text):
    nb = len(clients_df)
    age_moy = clients_df['Age'].mean()
    top_villes = clients_df['Ville'].value_counts().head(3).index.tolist()
    return f"Nous avons {nb} clients, d'âge moyen {age_moy:.0f} ans, principalement à {', '.join(top_villes)}."


def rep_livraison(text):
    return "Nous livrons partout en France sous 2 à 5 jours ouvrés."


def rep_paiement(text):
    return "Nous acceptons la carte bancaire, PayPal, et le paiement en 3x sans frais."


def rep_retour(text):
    return "Vous disposez de 14 jours pour retourner un article, remboursement sous 5 jours après réception du colis."


def rep_contact(text):
    return "Vous pouvez nous contacter au 01 23 45 67 89 ou par email à contact@monentreprise.com."


INTENT_HANDLERS = {
    "prix_produit": rep_prix_produit,
    "produit_moins_cher": rep_produit_moins_cher,
    "produit_plus_cher": rep_produit_plus_cher,
    "categories_disponibles": rep_categories_disponibles,
    "produits_categorie": rep_produits_categorie,
    "produit_plus_vendu": rep_produit_plus_vendu,
    "meilleurs_produits": rep_meilleurs_produits,
    "magasins_disponibles": rep_magasins_disponibles,
    "meilleur_magasin": rep_meilleur_magasin,
    "remise_disponible": rep_remise_disponible,
    "marque_produit": rep_marque_produit,
    "note_produit": rep_note_produit,
    "profil_clients": rep_profil_clients,
    "livraison": rep_livraison,
    "paiement": rep_paiement,
    "retour": rep_retour,
    "contact": rep_contact,
}


def get_chatbot_response(user_input: str) -> str:
    text = user_input.lower().strip()
    if not text:
        return "Pouvez-vous reformuler votre question ?"

    emb = model.encode(text, convert_to_tensor=True)
    scores = util.pytorch_cos_sim(emb, faq_embeddings)[0]
    best_idx = scores.argmax().item()
    best_score = scores[best_idx].item()

    if best_score < SEUIL_CONFIANCE:
        return "Désolé, je n'ai pas de réponse adaptée à votre question. Pouvez-vous reformuler ?"

    intent = faq_intents[best_idx]
    return INTENT_HANDLERS[intent](text)


# ============================================================
# Routes
# ============================================================
@app.route("/chat", methods=["POST"])
def chat():
    data = request.get_json(silent=True)
    if not data or "message" not in data or not data["message"].strip():
        return jsonify({"error": "Le champ 'message' est requis."}), 400

    try:
        reponse = get_chatbot_response(data["message"])
        return jsonify({"response": reponse})
    except Exception as e:
        return jsonify({"error": str(e)}), 500


@app.route("/health", methods=["GET"])
def health():
    return jsonify({"status": "ok", "sentiment_enabled": SENTIMENT_ENABLED, "reco_enabled": RECO_ENABLED})


@app.route("/sentiment", methods=["POST"])
def sentiment_analyser():
    """Analyse un texte quelconque à la volée."""
    if not SENTIMENT_ENABLED:
        return jsonify({"error": "Le modèle de sentiment n'est pas chargé."}), 503

    data = request.get_json(silent=True)
    if not data or "text" not in data or not data["text"].strip():
        return jsonify({"error": "Le champ 'text' est requis."}), 400

    try:
        sentiment, confiance = predire_sentiment(data["text"])
        return jsonify({"sentiment": sentiment, "confiance": confiance})
    except Exception as e:
        return jsonify({"error": str(e)}), 500


@app.route("/sentiment/global", methods=["GET"])
def sentiment_global():
    """Vue d'ensemble du sentiment, toutes catégories confondues + détail par catégorie.
    Utilisé par la page 'Avis Clients' de Symfony."""
    if not SENTIMENT_ENABLED:
        return jsonify({"error": "Le modèle de sentiment n'est pas chargé."}), 503

    avis = feedback_df.merge(produits_df[['Produit_ID', 'Nom_Produit', 'Catégorie']], on='Produit_ID', how='left')

    def repartition(sous_df):
        counts = sous_df['sentiment'].value_counts()
        total = len(sous_df)
        return {
            "positif": int(counts.get('positif', 0)),
            "neutre": int(counts.get('neutre', 0)),
            "négatif": int(counts.get('négatif', 0)),
            "total": total,
            "note_moyenne": round(sous_df['Note'].mean(), 2) if total else None,
        }

    par_categorie = {
        cat: repartition(sous_df)
        for cat, sous_df in avis.groupby('Catégorie')
    }

    pires_avis = (
        avis[avis['sentiment'] == 'négatif']
        .sort_values('sentiment_confiance', ascending=False)
        .head(5)[['Nom_Produit', 'Commentaire', 'Note', 'sentiment_confiance']]
        .rename(columns={'sentiment_confiance': 'confiance'})
        .to_dict(orient='records')
    )

    return jsonify({
        "global": repartition(avis),
        "par_categorie": par_categorie,
        "avis_negatifs_prioritaires": pires_avis,
    })


@app.route("/sentiment/produit/<produit_id>", methods=["GET"])
def sentiment_produit(produit_id):
    """Détail du sentiment pour un produit donné."""
    if not SENTIMENT_ENABLED:
        return jsonify({"error": "Le modèle de sentiment n'est pas chargé."}), 503

    avis_produit = feedback_df[feedback_df['Produit_ID'] == produit_id]
    if len(avis_produit) == 0:
        return jsonify({"error": "Aucun avis pour ce produit."}), 404

    counts = avis_produit['sentiment'].value_counts()
    return jsonify({
        "produit_id": produit_id,
        "nombre_avis": len(avis_produit),
        "note_moyenne": round(avis_produit['Note'].mean(), 2),
        "positif": int(counts.get('positif', 0)),
        "neutre": int(counts.get('neutre', 0)),
        "négatif": int(counts.get('négatif', 0)),
        "avis": avis_produit[['Commentaire', 'Note', 'sentiment']].to_dict(orient='records'),
    })


@app.route("/produits", methods=["GET"])
def liste_produits():
    """Liste des produits, utilisée par le formulaire 'Laisser un avis' côté Symfony."""
    produits = produits_df[['Produit_ID', 'Nom_Produit', 'Catégorie']].rename(
        columns={'Produit_ID': 'id', 'Nom_Produit': 'nom', 'Catégorie': 'categorie'}
    )
    return jsonify(produits.to_dict(orient='records'))


@app.route("/recommandations", methods=["POST"])
def recommandations():
    """Recommandations personnalisées. Body: {"produits_ids": ["P001", ...], "top_n": 5}
    Liste vide ou absente -> fallback 'meilleurs produits' (cold start)."""
    if not RECO_ENABLED:
        return jsonify({"error": "Le système de recommandation n'est pas chargé."}), 503

    data = request.get_json(silent=True) or {}
    produits_ids = data.get("produits_ids", [])
    top_n = int(data.get("top_n", 5))

    try:
        resultats = calculer_recommandations(produits_ids, top_n=top_n)
        return jsonify({"recommandations": resultats, "personnalise": len(produits_ids) > 0})
    except Exception as e:
        return jsonify({"error": str(e)}), 500


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5005, debug=True)