"""
==========================================================
ABSENSIIQ Embedding Repository
Version : 2.0
==========================================================
"""

from pathlib import Path
import numpy as np

from config import EMBEDDINGS_DIR


def get_embedding_path(employee_code: str) -> Path:
    """
    Menghasilkan path file embedding.
    """
    return EMBEDDINGS_DIR / f"{employee_code}.npy"


def save_embedding(employee_code: str, embedding: np.ndarray):

    path = get_embedding_path(employee_code)

    np.save(path, embedding.astype(np.float32))


def load_embedding(employee_code: str):

    path = get_embedding_path(employee_code)

    if not path.exists():

        return None

    return np.load(path)


def load_all_embeddings():

    database = {}

    for file in EMBEDDINGS_DIR.glob("*.npy"):

        database[file.stem] = np.load(file)

    return database


def employee_count():

    return len(load_all_embeddings())