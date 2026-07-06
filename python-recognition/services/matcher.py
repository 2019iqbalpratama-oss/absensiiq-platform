"""
==========================================================
ABSENSIIQ Face Matcher
Version : 2.0
==========================================================
"""

from config import SIMILARITY_THRESHOLD
from services.similarity import cosine_similarity


class FaceMatcher:
    """
    Melakukan pencocokan embedding wajah
    terhadap database embedding.
    """

    def __init__(self, database):

        self.database = database

    def update_database(self, database):

        self.database = database

    def match(self, embedding):

        if not self.database:

            return {
                "recognized": False,
                "employee_code": None,
                "confidence": 0.0
            }

        best_employee = None
        best_score = 0.0

        for employee_code, employee_embedding in self.database.items():

            score = cosine_similarity(
                embedding,
                employee_embedding
            )

            if score > best_score:

                best_score = score
                best_employee = employee_code

        recognized = (
            best_score >= SIMILARITY_THRESHOLD
        )

        return {

            "recognized": recognized,

            "employee_code":
                best_employee if recognized else None,

            "confidence":
                round(float(best_score), 4)

        }