<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Services\AttendanceService;

class AttendanceController extends Controller
{
    public function __construct(

        protected AttendanceService $service

    ) {
    }

    /**
     * Recognition API
     */
    public function recognize(Request $request)
    {
        $validated = $request->validate([

            'employee_code' => 'required',

            'confidence' => 'required|numeric',

            'photo' => 'nullable',

            'device' => 'nullable'

        ]);

        $result = $this->service->recognize(
            $validated
        );

        if (!$result['success']) {

            return response()->json(

                $result,

                404

            );

        }

        return response()->json([

            'success' => true,

            'message' => 'Attendance success.',

            'data' => $result['attendance']

        ]);
    }

    /**
     * Attendance History
     */
    public function index()
    {
        return Attendance::with(

            'employee'

        )->latest()->paginate(20);
    }
}