from pathlib import Path
import json
import joblib
import pandas as pd

from sklearn.model_selection import train_test_split
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
from sklearn.metrics import (
    accuracy_score,
    classification_report,
    confusion_matrix,
)

from app.preprocessing import preprocess_text

BASE_DIR = Path(__file__).resolve().parent.parent

DATASET_PATH = BASE_DIR / "datasets/raw/reviews_test.csv"
MODEL_DIR = BASE_DIR / "models"

MODEL_PATH = MODEL_DIR / "sentiment_model.joblib"
METRICS_PATH = MODEL_DIR / "metrics.json"

MODEL_VERSION = "1.0.0"

RATING_LABELS = {
    1: "negative",
    2: "negative",
    3: "neutral",
    4: "positive",
    5: "positive",
}

LABELS = ["negative", "neutral", "positive"]


def load_dataset():
    df = pd.read_csv(DATASET_PATH)

    required_columns = [
        "review_id",
        "original_review_text",
        "rating",
    ]

    for column in required_columns:
        if column not in df.columns:
            raise ValueError(f"Kolom {column} tidak ditemukan.")

    if "is_valid" not in df.columns:
        df["is_valid"] = 1

    if "sentiment" not in df.columns:
        df["rating"] = pd.to_numeric(df["rating"], errors="coerce")
        df["sentiment"] = df["rating"].map(RATING_LABELS)

    df["is_valid"] = pd.to_numeric(df["is_valid"], errors="coerce").fillna(0)

    df = df[df["is_valid"] == 1].copy()

    df = df.dropna(subset=["original_review_text", "sentiment"])

    df["sentiment"] = df["sentiment"].astype(str).str.lower().str.strip()

    df = df[df["sentiment"].isin(LABELS)]

    df["text"] = df["original_review_text"].astype(str).str.strip()

    df = df[df["text"].str.len() >= 3]

    df = df.drop_duplicates(subset=["review_id"])

    if df.empty:
        raise ValueError("Dataset tidak memiliki data valid.")

    return df


def train_model():
    MODEL_DIR.mkdir(parents=True, exist_ok=True)

    separator = "=" * 65
    line = "-" * 65

    # HEADER
    print("\n" + separator)
    print("             FRESHMART SENTIMENT ANALYSIS")
    print("                 MODEL TRAINING")
    print(separator)

    # 01. DATASET LOADING
    print("\n[01] DATASET LOADING")
    print(line)

    df = load_dataset()

    print(f"Dataset file       : {DATASET_PATH.name}")
    print(f"Total reviews      : {len(df)}")
    print(f"Unique reviews     : {df['review_id'].nunique()}")

    # 02. SENTIMENT DISTRIBUTION
    print("\n[02] SENTIMENT DISTRIBUTION")
    print(line)

    class_counts = df["sentiment"].value_counts()
    total_data = len(df)

    print(f"{'Sentiment':<15} {'Total':>10} {'Percentage':>15}")
    print(line)

    for label in LABELS:
        count = int(class_counts.get(label, 0))
        percentage = count / total_data * 100

        print(f"{label.capitalize():<15} " f"{count:>10} " f"{percentage:>14.2f}%")

    print(line)
    print(f"{'Total':<15} {total_data:>10}")

    # 03. DATASET SPLITTING
    print("\n[03] DATASET SPLITTING")
    print(line)

    X = df["text"]
    y = df["sentiment"]

    if class_counts.min() >= 2:
        X_train, X_test, y_train, y_test = train_test_split(
            X,
            y,
            test_size=0.2,
            random_state=42,
            stratify=y,
        )

        evaluate_model = True

        print("Split strategy     : Stratified")
        print("Training samples   :", len(X_train))
        print("Testing samples    :", len(X_test))

    else:
        X_train = X
        y_train = y

        evaluate_model = False

        print("Split strategy     : Disabled")
        print("Training samples   :", len(X_train))
        print("Testing samples    : 0")
        print("Warning            : Insufficient class samples.")

    # 04. TEXT PREPROCESSING
    print("\n[04] TEXT PREPROCESSING")
    print(line)

    X_train_clean = X_train.apply(preprocess_text)

    print("Normalization      : NFKC")
    print("Case folding       : Enabled")
    print("Stopword removal   : Sastrawi")
    print("Stemming           : Sastrawi")
    print("Status             : Completed")

    # 05. TF-IDF FEATURE EXTRACTION
    print("\n[05] TF-IDF FEATURE EXTRACTION")
    print(line)

    vectorizer = TfidfVectorizer(
        ngram_range=(1, 2),
        min_df=1,
        max_features=10000,
        sublinear_tf=True,
    )

    X_train_vectorized = vectorizer.fit_transform(X_train_clean)

    print("N-gram range       : (1, 2)")
    print("Maximum features   : 10,000")
    print("Vocabulary size    :", len(vectorizer.vocabulary_))
    print("Feature dimensions :", X_train_vectorized.shape[1])

    # 06. MODEL TRAINING
    print("\n[06] MODEL TRAINING")
    print(line)

    model = MultinomialNB(alpha=1.0)

    model.fit(
        X_train_vectorized,
        y_train,
    )

    print("Algorithm          : Multinomial Naive Bayes")
    print("Alpha              : 1.0")
    print("Training status    : Completed")
    print("Learned classes    :", ", ".join(model.classes_))

    # 07. MODEL EVALUATION
    print("\n[07] MODEL EVALUATION")
    print(line)

    if evaluate_model:
        X_test_clean = X_test.apply(preprocess_text)

        X_test_vectorized = vectorizer.transform(X_test_clean)

        predictions = model.predict(X_test_vectorized)

        accuracy = accuracy_score(
            y_test,
            predictions,
        )

        report = classification_report(
            y_test,
            predictions,
            labels=LABELS,
            zero_division=0,
            output_dict=True,
        )

        matrix = confusion_matrix(
            y_test,
            predictions,
            labels=LABELS,
        )

        print(f"Accuracy           : {accuracy:.4f}")
        print("\nClassification Report")
        print(line)

        print(
            f"{'Class':<15}" f"{'Precision':>12}" f"{'Recall':>12}" f"{'F1-Score':>12}"
        )

        for label in LABELS:
            values = report[label]

            print(
                f"{label.capitalize():<15}"
                f"{values['precision']:>12.4f}"
                f"{values['recall']:>12.4f}"
                f"{values['f1-score']:>12.4f}"
            )

        print("\nConfusion Matrix")
        print(line)

        print(f"{'Actual / Predicted':<20}", end="")

        for label in LABELS:
            print(f"{label.capitalize():>12}", end="")

        print()

        for index, label in enumerate(LABELS):
            print(f"{label.capitalize():<20}", end="")

            for value in matrix[index]:
                print(f"{value:>12}", end="")

            print()

    else:
        accuracy = None
        report = None
        matrix = None

        print("Evaluation status  : Skipped")
        print("Reason             : Insufficient class samples")

    # 08. MODEL EXPORT
    print("\n[08] MODEL EXPORT")
    print(line)

    artifact = {
        "model": model,
        "vectorizer": vectorizer,
        "version": MODEL_VERSION,
        "labels": LABELS,
    }

    joblib.dump(artifact, MODEL_PATH)

    metrics = {
        "version": MODEL_VERSION,
        "total_data": len(df),
        "train_data": len(X_train),
        "test_data": len(X_test) if evaluate_model else 0,
        "accuracy": accuracy,
        "classification_report": report,
        "confusion_matrix": (matrix.tolist() if matrix is not None else None),
        "labels": LABELS,
        "evaluation_performed": evaluate_model,
        "sentiment_distribution": {str(k): int(v) for k, v in class_counts.items()},
    }

    with open(
        METRICS_PATH,
        "w",
        encoding="utf-8",
    ) as file:
        json.dump(
            metrics,
            file,
            indent=4,
            ensure_ascii=False,
        )

    print("Model file         :", MODEL_PATH)
    print("Metrics file       :", METRICS_PATH)
    print("Export status      : Completed")

    # 09. FINAL SUMMARY
    print("\n" + separator)
    print("                 TRAINING SUMMARY")
    print(separator)

    print("Project            : FreshMart")
    print("Model              : Multinomial Naive Bayes")
    print("Feature extraction : TF-IDF")
    print("Dataset size       :", len(df))
    print("Training samples   :", len(X_train))
    print("Testing samples    :", len(X_test) if evaluate_model else 0)
    print("Evaluation         :", "Completed" if evaluate_model else "Skipped")

    if accuracy is not None:
        print(f"Accuracy           : {accuracy:.4f}")

    print("Model version      :", MODEL_VERSION)
    print("Status             : SUCCESS")

    print(separator + "\n")


if __name__ == "__main__":
    train_model()
