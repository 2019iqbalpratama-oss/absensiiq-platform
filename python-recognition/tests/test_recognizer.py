import numpy as np

from services.recognizer import Recognizer

recognizer = Recognizer()

embedding = np.load("embeddings/EMP001.npy")

result = recognizer.recognize_embedding(
    embedding
)

print(result)