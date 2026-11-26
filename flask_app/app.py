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
# Routes
# ============================================================
if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5005, debug=True)