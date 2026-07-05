import numpy as np


def cosine_similarity(vector1, vector2):
    """
    Menghitung Cosine Similarity antara dua embedding.
    """

    numerator = np.dot(vector1, vector2)

    denominator = (
        np.linalg.norm(vector1)
        *
        np.linalg.norm(vector2)
    )

    if denominator == 0:
        return 0.0

    return float(numerator / denominator)


def is_match(score, threshold):
    """
    Menentukan apakah similarity memenuhi threshold.
    """

    return score >= threshold