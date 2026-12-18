from pydantic import BaseModel, Field


class PredictRequest(BaseModel):
    text: str = Field(
        min_length=3,
        max_length=5000,
        description="Review text to analyze"
    )


class PredictResponse(BaseModel):
    sentiment: str
    confidence: float
    probabilities: dict[str, float]
    model_version: str
    original_text: str
    processed_text: str
