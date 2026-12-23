ALTER TABLE event_registrations
ADD attendance_status ENUM('Pending','Attended','Absent') NOT NULL DEFAULT 'Pending',
ADD checked_in_at DATETIME NULL;