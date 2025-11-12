<?php
session_start();
include 'supabase.php';

$user_name = $_SESSION['user']['fullname'] ?? 'User';

// Get current date/time for greeting
$hour = date('H');
$greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
$current_date = date('l, F j, Y, g:i A');

$specialists = [
  8 => [
    'name' => 'Dr. Santos',
    'role' => 'Psychologist',
    'availability' => [
      'Monday' => ['09:00 AM', '10:00 AM', '02:00 PM'],
      'Tuesday' => ['09:00 AM', '11:00 AM'],
      'Wednesday' => ['10:00 AM', '01:00 PM'],
      'Thursday' => ['09:00 AM', '03:00 PM'],
      'Friday' => ['10:00 AM', '02:00 PM']
    ]
  ],
  9 => [
    'name' => 'Dr. Reyes',
    'role' => 'Psychiatrist',
    'availability' => [
      'Monday' => ['08:00 AM', '01:00 PM'],
      'Tuesday' => ['10:00 AM', '03:00 PM'],
      'Wednesday' => ['09:00 AM', '11:00 AM'],
      'Thursday' => ['08:00 AM', '12:00 PM'],
      'Friday' => ['09:00 AM', '01:00 PM']
    ]
  ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Book Appointment - MindCare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary-teal: #5ad0be;
      --primary-teal-dark: #1aa592;
      --text-dark: #2b2f38;
      --text-muted: #7a828e;
      --bg-light: #f8f9fa;
      --sidebar-bg: #f5f6f7;
      --card-bg: #ffffff;
      --border-color: #e9edf5;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 250px;
      height: 100vh;
      background: var(--sidebar-bg);
      border-right: 1px solid var(--border-color);
      padding: 1.5rem;
      z-index: 1000;
      display: flex;
      flex-direction: column;
    }

    .sidebar .logo-wrapper {
      text-align: center;
      margin-bottom: 2rem;
    }

    .sidebar .logo-img {
      max-width: 100px;
    }

    .sidebar .nav-link {
      color: #2b2f38;
      padding: 0.65rem 1rem;
      border-radius: 8px;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 500;
      font-size: 0.625rem;
      text-decoration: none;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
    }

    .sidebar .nav-link:hover {
      background-color: rgba(90, 208, 190, 0.1);
      color: #5ad0be;
    }

    .sidebar .nav-link.active {
      background-color: #5ad0be;
      color: #ffffff;
    }

    /* Main Content Area */
    .main-wrapper {
      margin-left: 250px;
      padding: 2rem 3rem;
      width: calc(100% - 250px);
      min-height: 100vh;
    }

    /* Header */
    .page-header {
      margin-bottom: 2rem;
    }

    .page-header h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
    }

    .page-header h1 .user-name {
      color: var(--primary-teal);
    }

    .page-header .date-time {
      color: var(--text-muted);
      font-size: 1rem;
      margin-bottom: 2rem;
    }

    .section-heading {
      font-size: 2rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
    }

    .section-heading .highlight {
      color: var(--primary-teal);
    }

    .section-subtext {
      color: var(--text-dark);
      font-size: 1rem;
      margin-bottom: 2rem;
    }

    /* Specialist Cards */
    .specialist-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 1.5rem;
      margin-bottom: 3rem;
    }

    .specialist-card {
      background: var(--card-bg);
      border: 2px solid var(--border-color);
      border-radius: 12px;
      padding: 1.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
    }

    .specialist-card:hover {
      border-color: var(--primary-teal);
      box-shadow: 0 4px 12px rgba(90, 208, 190, 0.15);
    }

    .specialist-card.selected {
      border-color: var(--primary-teal);
      background: rgba(90, 208, 190, 0.02);
    }

    .specialist-badge {
      display: inline-block;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-bottom: 1rem;
      text-transform: uppercase;
    }

    .badge-psychologist {
      background: rgba(90, 208, 190, 0.1);
      color: var(--primary-teal);
    }

    .badge-psychiatrist {
      background: rgba(124, 58, 237, 0.1);
      color: #7c3aed;
    }

    .specialist-name {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .specialist-name svg {
      color: var(--primary-teal);
      flex-shrink: 0;
    }

    .specialist-role {
      color: var(--text-muted);
      font-size: 0.9rem;
      margin-bottom: 1.25rem;
    }

    .specialist-next {
      color: var(--text-dark);
      font-size: 0.85rem;
      margin-bottom: 0.25rem;
    }

    .specialist-time {
      color: var(--text-muted);
      font-size: 0.85rem;
    }

    .specialist-status {
      position: absolute;
      top: 1.5rem;
      right: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .status-available {
      color: var(--primary-teal);
    }

    .status-available::before {
      content: '●';
      font-size: 1rem;
    }

    .status-unavailable {
      color: #ef5350;
    }

    .status-unavailable::before {
      content: '●';
      font-size: 1rem;
    }

    .specialist-action {
      margin-top: 1.25rem;
      padding-top: 1.25rem;
      border-top: 1px solid var(--border-color);
    }

    .btn-book-specialist {
      background: var(--primary-teal);
      color: white;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      width: 100%;
    }

    .btn-book-specialist:hover {
      background: var(--primary-teal-dark);
    }

    /* Calendar Section */
    .booking-section {
      display: grid;
      grid-template-columns: 400px 1fr;
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .calendar-wrapper {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 1.5rem;
    }

    .calendar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .calendar-month {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text-dark);
    }

    .calendar-nav {
      display: flex;
      gap: 0.5rem;
    }

    .calendar-nav button {
      background: transparent;
      border: 1px solid var(--border-color);
      width: 32px;
      height: 32px;
      border-radius: 6px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
    }

    .calendar-nav button:hover {
      background: var(--bg-light);
      border-color: var(--primary-teal);
    }

    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 0.5rem;
    }

    .calendar-day-header {
      text-align: center;
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--text-muted);
      padding: 0.5rem;
    }

    .calendar-day {
      aspect-ratio: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      font-size: 0.9rem;
      cursor: pointer;
      transition: all 0.2s ease;
      color: var(--text-dark);
    }

    .calendar-day.empty {
      color: var(--text-muted);
      opacity: 0.3;
      cursor: default;
    }

    .calendar-day:not(.empty):hover {
      background: rgba(90, 208, 190, 0.1);
    }

    .calendar-day.selected {
      background: var(--primary-teal);
      color: white;
      font-weight: 600;
    }

    .calendar-day.today {
      border: 2px solid var(--primary-teal);
    }

    /* Time Slots */
    .timeslots-wrapper {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 1.5rem;
      max-height: 600px;
      overflow-y: auto;
    }

    .day-timeslots {
      margin-bottom: 1.5rem;
    }

    .day-timeslots:last-child {
      margin-bottom: 0;
    }

    .day-label {
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 0.75rem;
    }

    .timeslot-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
      gap: 0.75rem;
    }

    .timeslot-btn {
      background: var(--primary-teal);
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .timeslot-btn:hover {
      background: var(--primary-teal-dark);
      transform: translateY(-2px);
    }

    .timeslot-btn.selected {
      background: var(--primary-teal-dark);
      box-shadow: 0 4px 8px rgba(90, 208, 190, 0.3);
    }

    /* Submit Button */
    .submit-wrapper {
      text-align: center;
      margin-top: 2rem;
    }

    .btn-book {
      background: #0d9488;
      color: white;
      border: none;
      padding: 1rem 4rem;
      border-radius: 8px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
    }

    .btn-book:hover {
      background: #0f766e;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(13, 148, 136, 0.4);
    }

    .btn-book:disabled {
      background: var(--text-muted);
      cursor: not-allowed;
      box-shadow: none;
    }

    /* Alert */
    .alert {
      border-radius: 8px;
      border: none;
      margin-bottom: 2rem;
    }

    .alert-success {
      background-color: rgba(90, 208, 190, 0.1);
      color: var(--primary-teal-dark);
    }

    /* Responsive */
    @media (max-width: 1200px) {
      .booking-section {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      
      .main-wrapper {
        margin-left: 0;
        width: 100%;
        padding: 1.5rem;
      }

      .specialist-grid {
        grid-template-columns: 1fr;
      }

      .page-header h1 {
        font-size: 1.75rem;
      }

      .section-heading {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo-wrapper">
      <img src="images/MindCare.png" alt="MindCare Logo" class="logo-img" />
    </div>

    <nav class="nav flex-column" style="flex: 1;">
      <a class="nav-link" href="dashboard.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
        DASHBOARD
      </a>
      <a class="nav-link" href="assessment.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        ASSESSMENT
      </a>
      <a class="nav-link active" href="book_appointment.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
        BOOK APPOINTMENT
      </a>
      <a class="nav-link" href="appointments.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
        MY APPOINTMENTS
      </a>
      <a class="nav-link" href="profile.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        PROFILE
      </a>
      <a class="nav-link" href="faq.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        FAQS
      </a>
    </nav>

    <!-- Logout Button at Bottom -->
    <a href="logout.php" class="nav-link" style="margin-top: auto; color: #ef5350; border-top: 1px solid var(--border-color); padding-top: 1rem;">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
      LOGOUT
    </a>
  </div>

  <!-- Main Content -->
  <div class="main-wrapper">
    
    <!-- Header -->
    <div class="page-header">
      <h1><?= $greeting ?>, <span class="user-name"><?= htmlspecialchars($user_name) ?></span>!</h1>
      <p class="date-time">Today is <?= $current_date ?></p>
    </div>

    <!-- Success Alert -->
    <?php if (isset($_GET['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_GET['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Section Heading -->
    <h2 class="section-heading">Book an <span class="highlight">Appointment</span></h2>
    <p class="section-subtext">Please choose your preferred specialist below:</p>

    <!-- Specialist Selection -->
    <div class="specialist-grid">
      <?php foreach ($specialists as $id => $specialist): ?>
        <?php
          // Get next available appointment
          $days = array_keys($specialist['availability']);
          $nextDay = $days[0] ?? 'N/A';
          $nextTime = $specialist['availability'][$nextDay][0] ?? 'N/A';
          
          // Determine if available
          $isAvailable = !empty($specialist['availability']);
        ?>
        <div class="specialist-card" data-specialist="<?= $id ?>" onclick="selectSpecialist(<?= $id ?>)">
          <div class="specialist-status <?= $isAvailable ? 'status-available' : 'status-unavailable' ?>">
            <?= $isAvailable ? 'Available' : 'Unavailable' ?>
          </div>
          
          <div class="specialist-badge <?= strtolower($specialist['role']) === 'psychologist' ? 'badge-psychologist' : 'badge-psychiatrist' ?>">
            <?= $specialist['role'] ?>
          </div>
          
          <div class="specialist-name">
            <?= $specialist['name'] ?>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
          </div>
          
          <div class="specialist-role">Registered <?= $specialist['role'] === 'Psychiatrist' ? 'and Certified Psychiatrist' : $specialist['role'] ?></div>
          
          <div class="specialist-next">Next available at</div>
          <div class="specialist-time"><?= $nextTime ?> - <?= date('d', strtotime('next ' . $nextDay)) ?> Oct, <?= substr($nextDay, 0, 3) ?></div>
          
          <div class="specialist-action">
            <button class="btn-book-specialist" onclick="event.stopPropagation(); selectSpecialist(<?= $id ?>)">
              📅 Book Appointment
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Booking Section (Calendar + Time Slots) -->
    <div class="booking-section" id="bookingSection" style="display: none;">
      <!-- Calendar -->
      <div class="calendar-wrapper">
        <div class="calendar-header">
          <div class="calendar-month" id="calendarMonth">October 2025</div>
          <div class="calendar-nav">
            <button onclick="previousMonth()">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="15 18 9 12 15 6"></polyline>
              </svg>
            </button>
            <button onclick="nextMonth()">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
              </svg>
            </button>
          </div>
        </div>
        <div class="calendar-grid">
          <div class="calendar-day-header">Sun</div>
          <div class="calendar-day-header">Mon</div>
          <div class="calendar-day-header">Tue</div>
          <div class="calendar-day-header">Wed</div>
          <div class="calendar-day-header">Thu</div>
          <div class="calendar-day-header">Fri</div>
          <div class="calendar-day-header">Sat</div>
        </div>
        <div class="calendar-grid" id="calendarDays"></div>
      </div>

      <!-- Time Slots -->
      <div class="timeslots-wrapper" id="timeslotsWrapper">
        <p style="color: var(--text-muted); text-align: center;">Select a date to view available times</p>
      </div>
    </div>

    <!-- Submit Button -->
    <div class="submit-wrapper" id="submitWrapper" style="display: none;">
      <button class="btn-book" id="bookBtn" onclick="bookAppointment()" disabled>Book an Appointment</button>
    </div>

  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const specialists = <?= json_encode($specialists) ?>;
    let selectedSpecialist = null;
    let selectedDate = null;
    let selectedTime = null;
    let currentMonth = 9; // October (0-indexed)
    let currentYear = 2025;

    function selectSpecialist(id) {
      selectedSpecialist = id;
      document.querySelectorAll('.specialist-card').forEach(card => {
        card.classList.remove('selected');
      });
      document.querySelector(`[data-specialist="${id}"]`).classList.add('selected');
      document.getElementById('bookingSection').style.display = 'grid';
      generateCalendar();
      updateBookButton();
    }

    function generateCalendar() {
      const firstDay = new Date(currentYear, currentMonth, 1).getDay();
      const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
      const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
      
      document.getElementById('calendarMonth').textContent = `${monthNames[currentMonth]} ${currentYear}`;
      
      let calendarHTML = '';
      
      // Empty cells for days before month starts
      for (let i = 0; i < firstDay; i++) {
        calendarHTML += '<div class="calendar-day empty"></div>';
      }
      
      // Days of the month
      for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(currentYear, currentMonth, day);
        const dayName = date.toLocaleDateString('en-US', { weekday: 'long' });
        const isWeekday = date.getDay() >= 1 && date.getDay() <= 5;
        const isToday = date.toDateString() === new Date().toDateString();
        
        if (isWeekday) {
          calendarHTML += `<div class="calendar-day ${isToday ? 'today' : ''}" onclick="selectDate(${day})">${day}</div>`;
        } else {
          calendarHTML += `<div class="calendar-day empty">${day}</div>`;
        }
      }
      
      document.getElementById('calendarDays').innerHTML = calendarHTML;
    }

    function selectDate(day) {
      const date = new Date(currentYear, currentMonth, day);
      const dayName = date.toLocaleDateString('en-US', { weekday: 'long' });
      
      selectedDate = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
      
      document.querySelectorAll('.calendar-day:not(.empty)').forEach(d => d.classList.remove('selected'));
      event.target.classList.add('selected');
      
      displayTimeSlots(dayName);
      updateBookButton();
    }

    function displayTimeSlots(dayName) {
      const availability = specialists[selectedSpecialist].availability;
      const wrapper = document.getElementById('timeslotsWrapper');
      
      if (!availability[dayName]) {
        wrapper.innerHTML = '<p style="color: var(--text-muted); text-align: center;">No available times for this day</p>';
        return;
      }
      
      let html = `
        <div class="day-timeslots">
          <div class="day-label">${dayName}</div>
          <div class="timeslot-grid">
      `;
      
      availability[dayName].forEach(time => {
        html += `<button class="timeslot-btn" onclick="selectTime('${time}')">${time}</button>`;
      });
      
      html += `</div></div>`;
      wrapper.innerHTML = html;
    }

    function selectTime(time) {
      selectedTime = time;
      document.querySelectorAll('.timeslot-btn').forEach(btn => btn.classList.remove('selected'));
      event.target.classList.add('selected');
      updateBookButton();
    }

    function updateBookButton() {
      const btn = document.getElementById('bookBtn');
      const wrapper = document.getElementById('submitWrapper');
      
      if (selectedSpecialist && selectedDate && selectedTime) {
        btn.disabled = false;
        wrapper.style.display = 'block';
      } else {
        btn.disabled = true;
      }
    }

    function bookAppointment() {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = 'save_appointment.php';
      
      const fields = {
        user_id: <?= $_SESSION['user']['id'] ?>,
        specialist: selectedSpecialist,
        date: selectedDate,
        time: selectedTime
      };
      
      for (const [key, value] of Object.entries(fields)) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
      }
      
      document.body.appendChild(form);
      form.submit();
    }

    function previousMonth() {
      currentMonth--;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
      }
      generateCalendar();
    }

    function nextMonth() {
      currentMonth++;
      if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
      }
      generateCalendar();
    }
  </script>
</body>
</html>