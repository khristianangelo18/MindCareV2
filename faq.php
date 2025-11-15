<?php
session_start();
include 'supabase.php';
$user_name = $_SESSION['user']['fullname'] ?? 'User';  
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FAQ - MindCare</title>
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
      max-width: 125px;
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
      padding: 2rem;
      width: calc(100% - 250px);
      min-height: 100vh;
    }

    .content-inner {
      max-width: 900px;
      margin: 0 auto;
    }

    /* Header */
    .page-header {
      margin-bottom: 2rem;
      text-align: center;
    }

    .page-header h1 {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
    }

    .page-header h1 .user-name {
      color: var(--primary-teal);
    }

    .page-header .subtitle {
      color: var(--text-muted);
      font-size: 0.95rem;
    }

    /* FAQ Section */
    .faq-container {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .section-title {
      font-size: 1.3rem;
      font-weight: 600;
      color: var(--text-dark);
      margin: 0 0 1.5rem 0;
      text-align: center;
    }

    /* Accordion Styling */
    .faq-accordion {
      margin-top: 1.5rem;
    }

    .faq-item {
      background: var(--bg-light);
      border: 1px solid var(--border-color);
      border-radius: 8px;
      margin-bottom: 1rem;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .faq-item:hover {
      box-shadow: 0 2px 8px rgba(90, 208, 190, 0.1);
    }

    .faq-question {
      width: 100%;
      padding: 1.25rem 1.5rem;
      background: transparent;
      border: none;
      text-align: left;
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--text-dark);
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
    }

    .faq-question:hover {
      color: var(--primary-teal);
    }

    .faq-question::after {
      content: '+';
      font-size: 1.5rem;
      font-weight: 400;
      color: var(--primary-teal);
      transition: transform 0.3s ease;
    }

    .faq-question.active::after {
      content: '−';
      transform: rotate(180deg);
    }

    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .faq-answer.show {
      max-height: 500px;
    }

    .faq-answer-content {
      padding: 0 1.5rem 1.25rem 1.5rem;
      color: var(--text-muted);
      font-size: 0.9rem;
      line-height: 1.6;
    }

    .faq-answer-content a {
      color: var(--primary-teal);
      text-decoration: none;
      font-weight: 500;
    }

    .faq-answer-content a:hover {
      text-decoration: underline;
    }

    /* Back Button */
    .back-section {
      text-align: center;
      margin-top: 2rem;
    }

    .btn-back {
      background: transparent;
      border: 1px solid var(--border-color);
      color: var(--text-muted);
      padding: 0.75rem 2rem;
      border-radius: 8px;
      font-weight: 500;
      font-size: 0.9rem;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn-back:hover {
      background: var(--bg-light);
      border-color: var(--primary-teal);
      color: var(--primary-teal);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      
      .main-wrapper {
        margin-left: 0;
        width: 100%;
        padding: 1.5rem;
      }

      .faq-container {
        padding: 1.5rem;
      }

      .faq-question {
        font-size: 0.85rem;
        padding: 1rem;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo-wrapper">
      <img src="images/Mindcare.png" alt="MindCare Logo" class="logo-img" />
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
      <a class="nav-link" href="book_appointment.php">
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
      <a class="nav-link active" href="faq.php">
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
    <div class="content-inner">
      
      <!-- Header -->
      <div class="page-header">
        <h1>Hello, <span class="user-name"><?= htmlspecialchars($user_name) ?></span>!</h1>
        <p class="subtitle">Find answers to commonly asked questions</p>
      </div>

      <!-- FAQ Container -->
      <div class="faq-container">
        <h2 class="section-title">❓ Frequently Asked Questions</h2>

        <div class="faq-accordion">
          <!-- Question 1 -->
          <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
              How do I take a mental health assessment?
            </button>
            <div class="faq-answer">
              <div class="faq-answer-content">
                Go to the <a href="assessment.php">Assessment</a> page and answer the questions honestly. Your results will be summarized and stored for future reference.
              </div>
            </div>
          </div>

          <!-- Question 2 -->
          <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
              How do I book or reschedule an appointment?
            </button>
            <div class="faq-answer">
              <div class="faq-answer-content">
                Visit the <a href="book_appointment.php">Book Appointment</a> page to schedule a session. To reschedule, go to <a href="appointments.php">My Appointments</a> and select "Reschedule".
              </div>
            </div>
          </div>

          <!-- Question 3 -->
          <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
              What types of specialists are available?
            </button>
            <div class="faq-answer">
              <div class="faq-answer-content">
                We have licensed psychologists and psychiatrists available. Psychologists provide therapy and counseling, while psychiatrists can prescribe medication if needed.
              </div>
            </div>
          </div>

          <!-- Question 4 -->
          <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
              Is my data private and secure?
            </button>
            <div class="faq-answer">
              <div class="faq-answer-content">
                Yes. Your data is stored securely and only accessible to authorized professionals. We follow strict confidentiality and data protection standards.
              </div>
            </div>
          </div>

          <!-- Question 5 -->
          <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
              What should I expect during my first appointment?
            </button>
            <div class="faq-answer">
              <div class="faq-answer-content">
                Your first appointment will be an introductory session where you'll discuss your concerns, goals, and background with your specialist. This helps create a personalized treatment plan.
              </div>
            </div>
          </div>

          <!-- Question 6 -->
          <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
              Can I change my specialist after booking?
            </button>
            <div class="faq-answer">
              <div class="faq-answer-content">
                Yes, you can cancel your current appointment and book a new one with a different specialist from the <a href="book_appointment.php">Book Appointment</a> page.
              </div>
            </div>
          </div>
        </div>

        <div class="back-section">
          <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
        </div>
      </div>

    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function toggleFaq(button) {
      const answer = button.nextElementSibling;
      const isActive = button.classList.contains('active');
      
      // Close all other FAQs
      document.querySelectorAll('.faq-question').forEach(q => {
        q.classList.remove('active');
        q.nextElementSibling.classList.remove('show');
      });
      
      // Toggle current FAQ
      if (!isActive) {
        button.classList.add('active');
        answer.classList.add('show');
      }
    }

    // Open first FAQ by default
    document.addEventListener('DOMContentLoaded', function() {
      const firstQuestion = document.querySelector('.faq-question');
      if (firstQuestion) {
        toggleFaq(firstQuestion);
      }
    });
  </script>
</body>
</html>