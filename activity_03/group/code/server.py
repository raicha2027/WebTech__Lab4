from http.server import HTTPServer, SimpleHTTPRequestHandler
import json
import os

class CORSRequestHandler(SimpleHTTPRequestHandler):
    def end_headers(self):
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        super().end_headers()

    def do_GET(self):
        if self.path == '/api/dashboard':
            # Serve dashboard data
            dashboard_data = {
                "courses": [
                    {"id": 1, "name": "Introduction to Programming", "code": "CS101", "role": "Instructor"},
                    {"id": 2, "name": "Web Development", "code": "CS202", "role": "Instructor"},
                    {"id": 3, "name": "Database Systems", "code": "CS301", "role": "Observer"}
                ],
                "sessions": [
                    {"id": 1, "course": "CS101", "date": "2024-10-15", "time": "09:00 AM", "topic": "Python Basics"},
                    {"id": 2, "course": "CS202", "date": "2024-10-16", "time": "11:00 AM", "topic": "CSS Grid"},
                    {"id": 3, "course": "CS301", "date": "2024-10-17", "time": "02:00 PM", "topic": "SQL Queries"}
                ],
                "reports": [
                    {"id": 1, "title": "Weekly Attendance", "date": "2024-10-10", "type": "Attendance"},
                    {"id": 2, "title": "Course Performance", "date": "2024-10-08", "type": "Analytics"},
                    {"id": 3, "title": "Student Engagement", "date": "2024-10-05", "type": "Metrics"}
                ],
                "user": {
                    "name": "Petra Asima",
                    "role": "Faculty Intern",
                    "email": "p.asima@ashesi.edu.gh"
                }
            }
            
            self.send_response(200)
            self.send_header('Content-type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(dashboard_data).encode())
        else:
            # Serve static files
            super().do_GET()

def run_server():
    port = 8000
    server_address = ('', port)
    httpd = HTTPServer(server_address, CORSRequestHandler)
    print(f'Server running on http://localhost:{port}')
    print('Dashboard available at: http://localhost:8000/index.html')
    httpd.serve_forever()

if __name__ == '__main__':
    run_server()