import os
import numpy as np

EMBEDDING_DIR = "embeddings"


def save_embedding(employee_code, embedding):

    os.makedirs(EMBEDDING_DIR, exist_ok=True)

    path = os.path.join(
        EMBEDDING_DIR,
        f"{employee_code}.npy"
    )

    np.save(path, embedding)

    return path


def load_embedding(employee_code):

    path = os.path.join(
        EMBEDDING_DIR,
        f"{employee_code}.npy"
    )

    if not os.path.exists(path):
        return None

    return np.load(path)


def load_all_embeddings():

    data = {}

    os.makedirs(
        EMBEDDING_DIR,
        exist_ok=True
    )

    for file in os.listdir(EMBEDDING_DIR):

        if file.endswith(".npy"):

            employee = file.replace(".npy", "")

            data[employee] = np.load(
                os.path.join(
                    EMBEDDING_DIR,
                    file
                )
            )

    return data