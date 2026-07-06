"""
==========================================================
ABSENSIIQ Attendance Service
==========================================================
"""

import requests

from config import (
    LARAVEL_API,
    ATTENDANCE_ENDPOINT,
    API_TIMEOUT
)


class AttendanceService:

    def __init__(self):

        self.base_url = LARAVEL_API
        self.endpoint = ATTENDANCE_ENDPOINT

    def mark_attendance(
        self,
        employee_code,
        confidence
    ):
        """
        Mengirim hasil face recognition ke Laravel.
        """

        payload = {
            "employee_code": employee_code,
            "confidence": confidence
        }

        try:

            response = requests.post(
                f"{self.base_url}{self.endpoint}",
                json=payload,
                timeout=API_TIMEOUT
            )

            return {
                "success": True,
                "status_code": response.status_code,
                "response": response.json()
            }

        except requests.exceptions.ConnectionError:

            return {
                "success": False,
                "message": "Laravel API tidak dapat dihubungi."
            }

        except requests.exceptions.Timeout:

            return {
                "success": False,
                "message": "Request timeout."
            }

        except Exception as error:

            return {
                "success": False,
                "message": str(error)
            }