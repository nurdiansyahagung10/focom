
from fastapi import FastAPI, HTTPException

from app.schemas import PredictRequest, PredictResponse
from app.predictor import predict_sentiment, load_model


app = FastAPI(
    title="FreshMart Sentiment Analysis API",
    description="Indonesian fruit review sentiment analysis using TF-IDF and Multinomial Naive Bayes.",
    version="1.0.0",
)


@app.get("/")
def root():
    return {
        "message": "FreshMart Sentiment Analysis API",
        "version": "1.0.0",
        "docs": "/docs",
    }


@app.get("/health")
def health():
    try:
        model_data = load_model()

        return {
            "status": "healthy",
            "model_loaded": True,
            "model_version": model_data["version"],
        }

    except Exception as error:
        raise HTTPException(
            status_code=503,
            detail=f"Model unavailable: {str(error)}",
        )


@app.post(
    "/api/v1/predict",
    response_model=PredictResponse,
)
def predict(request: PredictRequest):
    try:
        result = predict_sentiment(request.text)
        return result

    except ValueError as error:
        raise HTTPException(
            status_code=422,
            detail=str(error),
        )

    except FileNotFoundError:
        raise HTTPException(
            status_code=503,
            detail="Sentiment model is not available.",
        )
