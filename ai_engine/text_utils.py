"""Text processing shared by the API (app.py) and the evaluation (evaluate.py)."""
import csv
import re
import unicodedata

# Score given to a label when one of its keywords appears in the question
FALLBACK_SCORE = 0.8


def load_keywords(path="keywords.csv"):
    """Return {label: [keyword, ...]} from a `label,keyword` CSV with a header row."""
    keywords = {}
    with open(path, "r", encoding="utf-8") as f:
        reader = csv.reader(f)
        next(reader)
        for row in reader:
            if len(row) >= 2:
                keywords.setdefault(row[0], []).append(row[1])
    return keywords


def preprocess_text(text):
    # 1. Minuscules
    text = text.lower()
    # 2. Suppression des accents
    text = ''.join(c for c in unicodedata.normalize('NFD', text) if unicodedata.category(c) != 'Mn')
    # 3. Suppression de la ponctuation (garde lettres, chiffres et espaces)
    text = re.sub(r'[^a-z0-9\s]', '', text)
    # 4. Suppression des espaces superflus
    return text.strip()


def apply_weighted_fallback(outputs, question, keywords):
    """Applique le système de fallback pondéré aux sorties du modèle"""
    scores = {pred['label']: pred['score'] for pred in outputs}

    text_lower = question.lower()
    for label, kw_list in keywords.items():
        for kw in kw_list:
            if kw.lower() in text_lower:
                # Si un mot-clé est trouvé, on met le score à FALLBACK_SCORE
                # sauf si le score existant est déjà plus élevé
                scores[label] = max(scores.get(label, 0), FALLBACK_SCORE)
                break

    sorted_scores = sorted(scores.items(), key=lambda x: x[1], reverse=True)
    return [{"label": label, "score": score} for label, score in sorted_scores]
