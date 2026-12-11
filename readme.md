# Pulse Lunges Platform: medical training quizzes with a French clinical NLP model

A web platform where medical students train on cardiac cases: they identify heart sounds from audio recordings, and they practise the patient interview by typing questions that a fine-tuned French medical language model understands.

*Bachelor's final-year project (2025). The UI and the model work in French.*

## My contribution

The PHP web application already existed. My work on it:

- **The AI engine (all of it):** the training dataset, fine-tuning [DrBERT](https://huggingface.co/Dr-BERT/DrBERT-4GB) to classify interview questions into 8 clinical themes, the keyword fallback, the Flask classification API, and its evaluation.
- **Backend hardening of the PHP application:** login checks on every protected page, output escaping, CSRF protection, password handling fixes, and the Docker setup.

## What it does

Three roles, each with its own login:

| Role | Can |
|---|---|
| **Student** | Take the three quiz levels and see the results. |
| **Teacher** | Create quizzes and courses (with audio), grade the level 3 cases, follow student results. |
| **Admin** | Accept student registrations, manage students and teachers, view all grades. |

Three quiz levels:

1. **Level 1:** multiple-choice questions on cardiac auscultation recordings (MP3).
2. **Level 2:** the same, with a clinical context (patient vitals and history).
3. **Level 3, clinical interview (AI):** the student interviews a virtual patient by typing free-text questions. The model detects which topic each question is about (for example, chest pain or current treatments), and the patient's answer on that topic is revealed. When the student has gathered enough information, they submit a final diagnosis, which the teacher grades.

## Architecture

```mermaid
flowchart LR
    B[Browser] --> W[PHP 8.2 + Apache<br/>web pages and forms]
    W -->|SQL| D[(MySQL 8<br/>users, quizzes, results)]
    W -->|POST /classify<br/>student question| A[Flask API + gunicorn<br/>fine-tuned DrBERT]
    A -->|theme + confidence| W
```

All four services (`web`, `db`, `ai`, `adminer`) run with Docker Compose.

## The AI engine

### Task

Classify a student's interview question into one of 8 themes:
`antécédents cardiovasculaires`, `douleur thoracique`, `durée`, `facteurs calmants`, `facteurs déclenchants`, `irradiation`, `résultats d'examen`, `traitements en cours`.

### Data

667 French interview questions labelled with their theme, 76 to 94 per theme. The full dataset is private. `ai_engine/dataset_sample.csv` shows the format (`question,theme`).

### Model

`Dr-BERT/DrBERT-4GB`, a RoBERTa-style model pre-trained on French medical text, fine-tuned for sequence classification (4 epochs, Hugging Face `Trainer`, best checkpoint by validation loss). Training script: `ai_engine/train.py`.

### Inference pipeline (`ai_engine/app.py`)

1. The raw question goes to the fine-tuned model, which scores every theme.
2. Keyword fallback: if the question contains a keyword listed for a theme in `keywords.csv`, that theme's score is raised to at least 0.8.
3. The API answers with the top theme, its confidence and a status: `cas_1` accepted, `cas_2` theme not expected in this case, `cas_3` confidence below 0.5, `cas_4` empty input or error.

### Evaluation

`ai_engine/evaluate.py` retrains the same recipe on a fixed, stratified 80% of the data and tests on the other 20%: **134 questions the model never saw**. Full report, with per-theme scores and the confusion matrix: [`ai_engine/EVALUATION.md`](ai_engine/EVALUATION.md).

| Input to the model | Accuracy | Macro F1 |
|---|---|---|
| Raw question | 95.5% | 0.956 |
| **Raw question + keyword fallback (deployed)** | **92.5%** | **0.925** |
| Lowercased, accents removed | 79.1% | 0.797 |
| Lowercased, accents removed + keyword fallback | 79.9% | 0.806 |

The evaluation also found a bug: the API used to lowercase the question and remove accents before classifying it, unlike the training data, which cost about 13 points against the deployed setup. The API now sends the raw question.

**Limits of these numbers:** one split of a small dataset, so about ±3 points. The test questions come from the same hand-written dataset as the training questions, so real students who phrase things differently may see lower accuracy. The model is a teaching tool and must not be used for real diagnosis.

## Run it

Requirements: Docker with Docker Compose.

```bash
git clone https://github.com/aanis2780/Pulse-Lunges-Platform.git
cd Pulse-Lunges-Platform
docker-compose up -d --build
```

| Service | URL |
|---|---|
| Web application | http://localhost:8080 |
| Adminer (database UI) | http://localhost:8081 (server `db`, user `root`, password `root_password`, database `school`) |
| AI API | http://localhost:5000 (`GET /health`, `POST /classify`) |

The database schema and demo accounts load automatically on the first start:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@admin.edu` | `admin` |
| Teacher | `prof@faculte.edu` | `pass` |
| Student | `etudiant@faculte.edu` | `pass` |

To use another database password, copy `.env.example` to `.env` before the first start.

**The trained model is not in this repository** (it is private). Without it in `ai_engine/model/`, the `ai` service does not start and level 3 cannot classify questions. Levels 1 and 2 work without it.

Try the classifier directly:

```bash
curl -X POST localhost:5000/classify -H "Content-Type: application/json" \
  -d '{"question":"Avez-vous mal à la poitrine ?","themes_attendus":["douleur thoracique"]}'
```

### Train and evaluate (needs `ai_engine/dataset.csv`)

```bash
cd ai_engine
pip install -r requirements-train.txt
python train.py      # writes model/ and label_mapping.txt
python evaluate.py   # writes EVALUATION.md, does not touch model/
```

## Project structure

```text
web/            PHP application (pages at the top level, form handlers in traitement/, admin dashboard in dash/)
ai_engine/      Flask API, training and evaluation scripts, keywords, label files
database/       MySQL schema and demo data (school.sql)
docker-compose.yml
```

## Status

This project is finished and no longer developed. See [`CHANGELOG.md`](CHANGELOG.md) for the final round of fixes.
