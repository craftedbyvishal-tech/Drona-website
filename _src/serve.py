"""
Local preview server for the DRONA site.

Same as `python -m http.server`, but every response is sent with
Cache-Control: no-store, so the browser always shows the latest build while
you're testing (the stock server lets browsers reuse old pages and styles).

    python _src/serve.py            # http://127.0.0.1:5173
    python _src/serve.py 8080
"""
import sys
from functools import partial
from http.server import SimpleHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent


class NoCacheHandler(SimpleHTTPRequestHandler):
    def end_headers(self):
        self.send_header("Cache-Control", "no-store, max-age=0")
        super().end_headers()

    def send_error(self, code, message=None, explain=None):
        # serve the site's own 404 page, like Vercel does
        page = ROOT / "404.html"
        if code == 404 and page.exists():
            body = page.read_bytes()
            self.send_response(404)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.send_header("Content-Length", str(len(body)))
            self.end_headers()
            if self.command != "HEAD":
                self.wfile.write(body)
            return
        super().send_error(code, message, explain)


if __name__ == "__main__":
    port = int(sys.argv[1]) if len(sys.argv) > 1 else 5173
    server = ThreadingHTTPServer(("127.0.0.1", port), partial(NoCacheHandler, directory=str(ROOT)))
    print(f"DRONA preview on http://127.0.0.1:{port}  (no caching)")
    server.serve_forever()
