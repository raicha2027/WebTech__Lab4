// Global data store
let dashboardData = {};

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
    setupNavigation();
    setupEventListeners();
});

// Load data from Python backend API
async function loadDashboardData() {
    try {
        const response = await fetch('http://localhost:8000/api/dashboard');
        dashboardData = await response.json();
        updateDashboard();
        populateCourses();
        populateSessions();
        populateReports();
    } catch (error) {
        console.error('Error loading dashboard data:', error);
        // Fallback to mock data if server is not running
        dashboardData = getMockData();
        updateDashboard();
        populateCourses();
        populateSessions();
        populateReports();
    }
}

// Mock data for demonstration
function getMockData() {
    return {
        "courses": [
            {"id": 1, "name": "Introduction to Programming", "code": "CS101", "role": "Instructor"},
            {"id": 2, "name": "Web Development", "code": "CS202", "role": "Instructor"},
            {"id": 3, "name": "Database Systems", "code": "CS301", "role": "Observer"},
            {"id": 4, "name": "Data Structures", "code": "CS210", "role": "Instructor"}
        ],
        "sessions": [
            {"id": 1, "course": "CS101", "date": "2024-10-15", "time": "09:00 AM", "topic": "Python Basics"},
            {"id": 2, "course": "CS202", "date": "2024-10-16", "time": "11:00 AM", "topic": "CSS Grid & Flexbox"},
            {"id": 3, "course": "CS301", "date": "2024-10-17", "time": "02:00 PM", "topic": "SQL Queries"},
            {"id": 4, "course": "CS210", "date": "2024-10-18", "time": "10:00 AM", "topic": "Linked Lists"}
        ],
        "reports": [
            {"id": 1, "title": "Weekly Attendance Report", "date": "2024-10-10", "type": "Attendance"},
            {"id": 2, "title": "Course Performance Analytics", "date": "2024-10-08", "type": "Analytics"},
            {"id": 3, "title": "Student Engagement Metrics", "date": "2024-10-05", "type": "Metrics"},
            {"id": 4, "title": "Monthly Progress Summary", "date": "2024-10-01", "type": "Summary"}
        ],
        "user": {
            "name": "Dr. Akosua Mensah",
            "role": "Faculty Intern",
            "email": "a.mensah@ashesi.edu.gh"
        }
    };
}

// Update dashboard with loaded data
function updateDashboard() {
    // Update user welcome
    document.getElementById('userName').textContent = "Faculty Intern";
    document.getElementById('welcomeMessage').textContent = "";
    
    // Update stats
    document.getElementById('totalCourses').textContent = dashboardData.courses.length;
    document.getElementById('upcomingSessions').textContent = dashboardData.sessions.length;
    document.getElementById('recentReports').textContent = dashboardData.reports.length;
    
    
}

// Populate courses table
function populateCourses() {
    const tbody = document.getElementById('coursesTableBody');
    tbody.innerHTML = '';
    
    dashboardData.courses.forEach(course => {
        const row = document.createElement('tr');
        const roleClass = course.role === 'Instructor' ? 'role-instructor' : 'role-observer';
        
        row.innerHTML = `
            <td>${course.code}</td>
            <td>${course.name}</td>
            <td><span class="role-badge ${roleClass}">${course.role}</span></td>
            <td>
                <button class="action-btn small" onclick="viewCourse(${course.id})">View</button>
                <button class="action-btn small" onclick="editCourse(${course.id})">Edit</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Populate courses dynamically
function populateCourses() {
    const container = document.querySelector("#courses .cards-container");
    container.innerHTML = "";

    dashboardData.courses.forEach(course => {
        const card = document.createElement("div");
        card.className = "card";
        card.innerHTML = `
            <h3>${course.name}</h3>
            <p><strong>Course Code:</strong> ${course.code}</p>
            <p><strong>Schedule:</strong> ${course.schedule}</p>
        `;
        container.appendChild(card);
    });
}

// Populate sessions dynamically
function populateSessions() {
    const container = document.querySelector("#sessions .cards-container");
    container.innerHTML = "";

    dashboardData.sessions.forEach(session => {
        const card = document.createElement("div");
        card.className = "card";
        card.innerHTML = `
            <h3>${session.course} - ${session.topic}</h3>
            <p><strong>Date:</strong> ${session.date}</p>
            <p><strong>Time:</strong> ${session.time}</p>
        `;
        container.appendChild(card);
    });
}

// Populate reports dynamically
function populateReports() {
    const container = document.querySelector("#reports .cards-container");
    container.innerHTML = "";

    dashboardData.reports.forEach(report => {
        const card = document.createElement("div");
        card.className = "card";
        card.innerHTML = `
            <h3>${report.title}</h3>
            <p><strong>Type:</strong> ${report.type}</p>
            <p><strong>Generated:</strong> ${report.date}</p>
        `;
        container.appendChild(card);
    });
}

// Navigation setup
function setupNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const sectionId = this.getAttribute('data-section');
            showSection(sectionId);
            
            // Update active states
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
}




// Show specific section
function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => section.classList.remove('active'));
    
    // Show target section
    const targetSection = document.getElementById(sectionId);
    if (targetSection) {
        targetSection.classList.add('active');
        
        // Update section title
        const sectionTitles = {
            'dashboard': 'Faculty Intern Dashboard',
            'courses': 'Course Management',
            'sessions': 'Teaching Sessions',
            'reports': 'Reports & Analytics',
            'auditors': 'Audit Management'
        };
        document.getElementById('sectionTitle').textContent = sectionTitles[sectionId] || 'Dashboard';
    }
}

// Event listeners setup
function setupEventListeners() {
    // Logout button
    document.getElementById('logoutBtn').addEventListener('click', function() {
        if (confirm('Are you sure you want to logout?')) {
            alert('Logging out...');
            // In a real application, this would redirect to login page
        }
    });
}

// Placeholder functions for actions
function viewCourse(courseId) {
    alert(`Viewing course details for ID: ${courseId}`);
}

function editCourse(courseId) {
    alert(`Editing course with ID: ${courseId}`);
}

function viewSession(sessionId) {
    alert(`Viewing session details for ID: ${sessionId}`);
}

function editSession(sessionId) {
    alert(`Editing session with ID: ${sessionId}`);
}

function viewReport(reportId) {
    alert(`Viewing report with ID: ${reportId}`);
}

function downloadReport(reportId) {
    alert(`Downloading report with ID: ${reportId}`);
}

// Add some CSS for small buttons
const style = document.createElement('style');
style.textContent = `
    .action-btn.small {
        padding: 6px 12px;
        font-size: 0.8rem;
        margin-right: 5px;
    }
    
    .card-actions {
        margin-top: 15px;
        display: flex;
        gap: 10px;
    }
`;
document.head.appendChild(style);