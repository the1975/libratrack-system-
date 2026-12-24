# Salin file ini menjadi config.py pada ESP32 (jangan di-commit ke Git)

WIFI_SSID = "NAMA_WIFI_24GHZ"
WIFI_PASSWORD = "PASSWORD_WIFI"
API_URL = "http://192.168.1.8:8000/api/attendance/scan"
DEVICE_CODE = "RFID-001"
DEVICE_TOKEN = "lt_tempel_token_dari_dashboard"

SPI_ID = 2
PIN_SCK = 18
PIN_MOSI = 23
PIN_MISO = 19
PIN_RST = 22
PIN_CS = 5

PIN_LED = 2
PIN_BUZZER = 13

LOCAL_DEBOUNCE_SECONDS = 3
HTTP_TIMEOUT_SECONDS = 5
