from services.similarity import cosine_similarity
import numpy as np

a = np.array([1, 2, 3])
b = np.array([1, 2, 3])
c = np.array([3, 2, 1])

print("=" * 40)
print("TEST 1")
print(cosine_similarity(a, b))

print("=" * 40)
print("TEST 2")
print(cosine_similarity(a, c))