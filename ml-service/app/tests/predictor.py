from app.predictor import predict_sentiment

samples = [
    "Buah mangga sangat segar dan manis.",
    "Buahnya biasa saja, tidak terlalu istimewa.",
    "Buah yang saya terima busuk dan tidak segar.",
]

for text in samples:
    result = predict_sentiment(text)

    print("\nOriginal:", text)
    print("Sentiment:", result["sentiment"])
    print("Confidence:", result["confidence"])
    print("Processed:", result["processed_text"])
