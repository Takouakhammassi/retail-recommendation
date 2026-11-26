# Livrable — Chatbot Ventes + Sentiment + Recommandation (Modélisation + Symfony + Flask)

## Contenu de ce dossier

| Élément | Description |
|---|---|
| `Chatbot_Modelisation.ipynb` | Comparaison de 3 modèles NLP pour le chatbot |
| `NLP_Representations_Ventes.ipynb` | Concepts NLP appliqués aux données du projet |
| `SentimentAnalysis_FineTuning.ipynb` | Fine-tuning CamemBERT pour l'analyse de sentiment |
| `Systeme_Recommandation_Ventes.ipynb` | Système de recommandation hybride (contenu + qualité + sentiment), avec détection d'anomalies sur les avis |
| `chatbot_faq_ventes.xlsx` | FAQ (67 questions, 17 intents) |
| `flask_app/` | API Flask : chatbot + sentiment + recommandations |
| `symfony_project/` | Application web complète |

## Ordre de mise en route

### 1. Chatbot (obligatoire)
Exécutez `Chatbot_Modelisation.ipynb` jusqu'à la section 7, placez `faq_data.pt` dans `flask_app/models/`.

### 2. Analyse de sentiment (recommandé)
Exécutez `SentimentAnalysis_FineTuning.ipynb` (GPU activé), dézippez le modèle téléchargé dans `flask_app/models/sentiment_camembert_finetune/`.

### 3. Système de recommandation (nécessite l'étape 2 terminée)
Exécutez `Systeme_Recommandation_Ventes.ipynb` (réutilise le modèle de sentiment de l'étape 2 — uploadez son zip quand demandé). Placez `recommandation_artefacts.pkl` téléchargé dans `flask_app/models/`.

### 4. Installation de l'application
Suivez `symfony_project/README.md`.

## Fonctionnalités par page (sidebar Symfony)

| Page | Ce qu'elle fait | Dépend de |
|---|---|---|
| Assistant (chat) | Questions/réponses sur produits, ventes, magasins, sentiment, meilleurs produits | Étape 1 (+ 2 et 3 pour les réponses enrichies) |
| Avis Clients | Dashboard sentiment par catégorie (historique + avis déposés en direct) | Étape 2 |
| Laisser un avis | Formulaire de dépôt d'avis, stocké en base MySQL, sentiment calculé à la volée | Étape 2 |
| Recommandé pour vous | Recommandations personnalisées basées sur vos avis déposés (fallback "meilleurs produits" si aucun avis) | Étape 3 |

Chaque fonctionnalité se dégrade proprement (message clair, pas d'erreur) si son modèle n'est pas encore chargé — vous pouvez avancer étape par étape sans tout bloquer.

Chaque sous-dossier a son propre README avec le détail des commandes.
