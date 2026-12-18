
import re
import unicodedata

from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from Sastrawi.StopWordRemover.StopWordRemoverFactory import (
    StopWordRemoverFactory
)

stemmer = StemmerFactory().create_stemmer()

stopword_factory = StopWordRemoverFactory()
stopword_remover = stopword_factory.create_stop_word_remover()


def clean_text(text: str) -> str:
    text = unicodedata.normalize("NFKC", text)
    text = text.lower()
    text = re.sub(r"http\S+|www\S+", " ", text)
    text = re.sub(r"<[^>]+>", " ", text)
    text = re.sub(r"[^a-zA-Z\s]", " ", text)
    text = re.sub(r"\s+", " ", text)

    return text.strip()


def remove_stopwords(text: str) -> str:
    return stopword_remover.remove(text)


def stem_text(text: str) -> str:
    return stemmer.stem(text)


def preprocess_text(text: str) -> str:
    text = clean_text(text)
    text = remove_stopwords(text)
    text = stem_text(text)

    return text
