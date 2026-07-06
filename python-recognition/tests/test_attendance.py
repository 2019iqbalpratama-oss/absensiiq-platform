from services.attendance import AttendanceService

attendance = AttendanceService()

result = attendance.mark_attendance(
    employee_code="EMP001",
    confidence=0.9875
)

print(result)