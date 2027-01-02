<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Coordinator;
use App\Services\Website\CoordinatorDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** لوحة تحكم المنسق: الرئيسية، سجل الموظفين، وتفاصيل كل موظف (حارس coordinator) */
class CoordinatorDashboardController extends Controller
{
    public function __construct(private readonly CoordinatorDashboardService $dashboard) {}

    public function home(Request $request): View
    {
        $coordinator = $this->coordinator();
        $data = $this->dashboard->homeData($coordinator, (string) $request->query('q', ''));

        return view('website.coordinator.dashboard.home', $data + [
            'coordinator' => $coordinator,
            'activeNav' => 'home',
        ]);
    }

    public function employees(Request $request): View
    {
        $coordinator = $this->coordinator();
        $data = $this->dashboard->employeesData(
            coordinator: $coordinator,
            search: (string) $request->query('q', ''),
            status: (string) $request->query('status', ''),
            page: (int) $request->query('page', 1),
            perPage: 10,
            path: route('coordinator.employees.index'),
            query: $request->only(['q', 'status']),
        );

        return view('website.coordinator.dashboard.employees.index', $data + [
            'coordinator' => $coordinator,
            'activeNav' => 'employees',
        ]);
    }

    public function showEmployee(int $employee): View
    {
        $coordinator = $this->coordinator();
        $details = $this->dashboard->employeeDetails($coordinator, $employee);
        abort_if($details === null, 404);

        return view('website.coordinator.dashboard.employees.show', $details + [
            'coordinator' => $coordinator,
            'activeNav' => 'employees',
        ]);
    }

    public function showCertificate(int $nominee): View|RedirectResponse
    {
        $coordinator = $this->coordinator();
        $record = $this->dashboard->findCoordinatorCertificate($coordinator, $nominee);
        abort_if($record === null, 404);

        if ($record->certificate_url && preg_match('#^(/|https?://)#i', $record->certificate_url)) {
            return redirect()->away($record->certificate_url);
        }

        return view('website.coordinator.dashboard.certificate', [
            'coordinator' => $coordinator,
            'nominee' => $record,
            'issuedAtLabel' => $this->dashboard->formatArabicDate($record->certificate_issued_at),
            'courseDateLabel' => $this->dashboard->formatCourseDateRange($record->nomination),
        ]);
    }

    private function coordinator(): Coordinator
    {
        /** @var Coordinator $coordinator */
        $coordinator = Auth::guard('coordinator')->user();

        return $coordinator;
    }
}
