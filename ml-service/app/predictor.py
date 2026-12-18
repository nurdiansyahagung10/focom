from pathlib import Path
import joblib

from app.preprocessing import preprocess_text

BASE_DIR = Path(__file__).resolve().parent.parent
MODEL_PATH = BASE_DIR / "models" / "sentiment_model.joblib"

artifact = None


def load_model():
    global artifact

    if artifact is None:
        if not MODEL_PATH.exists():
            raise FileNotFoundError(
                "Model belum tersedia. Jalankan training terlebih dahulu."
            )

        artifact = joblib.load(MODEL_PATH)

    return artifact


def predict_sentiment(text: str):
    if not isinstance(text, str) or len(text.strip()) < 3:
        raise ValueError("Teks ulasan minimal 3 karakter.")

    model_data = load_model()

    model = model_data["model"]
    vectorizer = model_data["vectorizer"]

    processed_text = preprocess_text(text)

    if not processed_text:
        raise ValueError("Teks tidak memiliki kata yang dapat dianalisis.")

    vectorized_text = vectorizer.transform([processed_text])

    prediction = model.predict(vectorized_text)[0]

    probabilities = model.predict_proba(vectorized_text)[0]

    class_probabilities = {
        label: float(probability)
        for label, probability in zip(model.classes_, probabilities)
    }

    prediction = model.classes_[probabilities.argmax()]

    confidence = float(probabilities.max())


    return {
        "sentiment": str(prediction),
        "confidence": confidence,
        "probabilities": class_probabilities,
        "model_version": model_data["version"],
        "original_text": text,
        "processed_text": processed_text,
    }
