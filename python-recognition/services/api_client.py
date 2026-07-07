"""
==========================================================
ABSENSIIQ Laravel API Client
Version : 3.0
==========================================================
"""

import requests

from config import (
    LARAVEL_API,
    ATTENDANCE_ENDPOINT,
    API_TIMEOUT
)


class AttendanceAPI:

    def __init__(self):

        self.url = (
            LARAVEL_API +
            ATTENDANCE_ENDPOINT
        )

    def send(
        self,
        employee_code,
        confidence,
        photo=None,
        device="ABSENSIIQ AI"
    ):

        payload = {

            "employee_code": employee_code,

            "confidence": confidence,

            "photo": photo,

            "device": device

        }

        try:

            response = requests.post(

                self.url,

                json=payload,

                timeout=API_TIMEOUT

            )

            response.raise_for_status()

            return response.json()

        except requests.exceptions.RequestException as e:

            return {

                "success": False,

                "message": str(e)

            }