import hmac
import json
import os
import traceback
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path

from app.services.prophet_service import run_prophet_forecast
from app.services.regression_service import run_regression_analysis
from app.utils.validators import validate_prophet_payload, validate_regression_payload
from app.utils.xlsx_parser import parse_xlsx_base64


def _load_env_file():
    env_path = Path(__file__).resolve().parent.parent / ".env"
    if not env_path.is_file():
        return
    for raw in env_path.read_text(encoding="utf-8").splitlines():
        line = raw.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, val = line.split("=", 1)
        key = key.strip()
        val = val.strip().strip('"').strip("'")
        if key and key not in os.environ:
            os.environ[key] = val


_load_env_file()

API_HOST = os.environ.get("PYTHON_HOST", "127.0.0.1")
API_PORT = int(os.environ.get("PORT", os.environ.get("PYTHON_PORT", "5000")))
API_TOKEN = os.environ.get("PYTHON_API_TOKEN", "")
MAX_BODY_BYTES = 10 * 1024 * 1024


class AnalysisHandler(BaseHTTPRequestHandler):
    server_version = "SiPahangPythonService/1.0"

    def log_message(self, format, *args):
        print(f"[PY-API] {self.address_string()} - {format % args}")

    def _send_json(self, status_code: int, payload: dict):
        body = json.dumps(payload, ensure_ascii=False).encode("utf-8")
        self.send_response(status_code)
        self.send_header("Content-Type", "application/json; charset=utf-8")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)

    def _authorized(self) -> bool:
        if not API_TOKEN:
            return True
        provided = self.headers.get("X-Internal-Token", "")
        return hmac.compare_digest(provided, API_TOKEN)

    def _read_json(self) -> dict:
        length = int(self.headers.get("Content-Length", "0"))
        if length <= 0 or length > MAX_BODY_BYTES:
            raise ValueError("Ukuran body permintaan tidak valid.")
        raw = self.rfile.read(length)
        data = json.loads(raw.decode("utf-8"))
        if not isinstance(data, dict):
            raise ValueError("Payload JSON harus berupa objek.")
        return data

    def do_GET(self):
        if self.path == "/health":
            self._send_json(200, {
                "status": "success",
                "message": "Python Processing Service aktif",
                "data": {"service": "sipahang-python-service", "version": "1.0"},
            })
            return

        self._send_json(404, {
            "status": "error",
            "message": "Endpoint tidak ditemukan.",
            "data": None,
        })

    def do_POST(self):
        if not self._authorized():
            self._send_json(401, {
                "status": "error",
                "message": "Akses layanan internal ditolak (token tidak valid).",
                "data": None,
            })
            return

        try:
            payload = self._read_json()

            if self.path == "/regression/analyze":
                dataset, alpha, commodity_name = validate_regression_payload(payload)
                result = run_regression_analysis(dataset, alpha=alpha, commodity_name=commodity_name)
                self._send_json(200, {
                    "status": "success",
                    "message": "Analisis Regresi Linier Berganda berhasil.",
                    "data": result,
                })
                return

            if self.path == "/prophet/forecast":
                dataset, forecast_period, train_ratio, commodity_name = validate_prophet_payload(payload)
                result = run_prophet_forecast(
                    dataset,
                    forecast_period=forecast_period,
                    train_ratio=train_ratio,
                    commodity_name=commodity_name,
                )
                self._send_json(200, {
                    "status": "success",
                    "message": "Prediksi Prophet berhasil.",
                    "data": result,
                })
                return

            if self.path == "/pihps/parse":
                b64 = payload.get("file_base64", "")
                if not isinstance(b64, str) or not b64:
                    raise ValueError("Data file XLSX (file_base64) wajib dikirim.")
                parsed = parse_xlsx_base64(b64)
                self._send_json(200, {
                    "status": "success",
                    "message": "File XLSX berhasil dibaca.",
                    "data": parsed,
                })
                return

            self._send_json(404, {
                "status": "error",
                "message": "Endpoint tidak ditemukan.",
                "data": None,
            })

        except ValueError as e:
            self._send_json(422, {
                "status": "error",
                "message": str(e),
                "data": None,
            })
        except Exception as e:
            print("[PY-API ERROR]", traceback.format_exc())
            self._send_json(500, {
                "status": "error",
                "message": f"Gagal memproses model statistik: {type(e).__name__}",
                "data": None,
            })


def main():
    server = ThreadingHTTPServer((API_HOST, API_PORT), AnalysisHandler)
    print(f"[PY-API] SiPahang Python Processing Service berjalan di http://{API_HOST}:{API_PORT}")
    try:
        server.serve_forever()
    except KeyboardInterrupt:
        print("\n[PY-API] Service dihentikan.")
        server.server_close()


if __name__ == "__main__":
    main()

