<?php

class DashboardController {
    public static function index(): void {
        $page_title    = 'Dashboard';
        $total_leads   = LeadModel::count();
        $total_students = StudentModel::count();
        $total_appts   = AppointmentModel::totalCount();
        $total_tasks   = TaskModel::pendingCount();
        $recent_leads  = LeadModel::recent(6);
        $upcoming_tasks = TaskModel::upcoming(6);

        ob_start();
        require APP_PATH . '/views/dashboard/index.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }
}
