"""
==========================================================
ABSENSIIQ Renderer
Version : 2.0
==========================================================
"""

import cv2

from config import (
    COLOR_SUCCESS,
    COLOR_UNKNOWN,
    COLOR_TEXT,
    FONT_SCALE,
    FONT_THICKNESS,
    BOX_THICKNESS
)


class Renderer:

    @staticmethod
    def draw(frame, result):

        x1, y1, x2, y2 = result["bbox"]

        if result["recognized"]:

            color = COLOR_SUCCESS

            label = (
                f'{result["employee_code"]} '
                f'{result["confidence"]:.2f}'
            )

        else:

            color = COLOR_UNKNOWN

            label = (
                f'UNKNOWN '
                f'{result["confidence"]:.2f}'
            )

        cv2.rectangle(
            frame,
            (x1, y1),
            (x2, y2),
            color,
            BOX_THICKNESS
        )

        cv2.putText(
            frame,
            label,
            (x1, y1 - 10),
            cv2.FONT_HERSHEY_SIMPLEX,
            FONT_SCALE,
            color,
            FONT_THICKNESS
        )

    @staticmethod
    def draw_fps(frame, fps):

        cv2.putText(
            frame,
            f"FPS : {fps:.1f}",
            (15, 30),
            cv2.FONT_HERSHEY_SIMPLEX,
            0.8,
            COLOR_TEXT,
            2
        )