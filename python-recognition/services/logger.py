"""
==========================================================
ABSENSIIQ Logger
Version : 2.0
==========================================================
"""

from datetime import datetime

from config import LOG_FILE


def write_log(message):

    timestamp = datetime.now().strftime(
        "%Y-%m-%d %H:%M:%S"
    )

    with open(
        LOG_FILE,
        "a",
        encoding="utf-8"
    ) as file:

        file.write(
            f"[{timestamp}] {message}\n"
        )


def recognition_log(

    employee_code,

    confidence,

    status

):

    write_log(

        f"{employee_code} | "

        f"{confidence:.4f} | "

        f"{status}"

    )


def error_log(message):

    write_log(

        f"ERROR | {message}"

    )