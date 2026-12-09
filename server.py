#!/usr/bin/env python3
"""
Simple HTTP server to serve the HTML file on port 5000
"""
import http.server
import socketserver
import os

PORT = 5000
HOST = "0.0.0.0"

class CustomHTTPRequestHandler(http.server.SimpleHTTPRequestHandler):
    def do_GET(self):
        # Serve index.html for root path
        if self.path == '/':
            self.path = '/index.html'
        return super().do_GET()

if __name__ == "__main__":
    # Change to the directory containing the HTML file
    os.chdir(os.path.dirname(os.path.abspath(__file__)))
    
    with socketserver.TCPServer((HOST, PORT), CustomHTTPRequestHandler) as httpd:
        print(f"Serving HTTP on {HOST} port {PORT}")
        print(f"Visit http://localhost:{PORT} to view the page")
        httpd.serve_forever()
