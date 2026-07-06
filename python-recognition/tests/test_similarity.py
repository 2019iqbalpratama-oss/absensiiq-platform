import numpy as np

from services.similarity import cosine_similarity


vector1 = np.ones(512, dtype=np.float32)
vector2 = np.ones(512, dtype=np.float32)

score = cosine_similarity(
    vector1,
    vector2
)

print("=" * 40)
print("Similarity Test")
print("=" * 40)
print(score)
print("=" * 40)