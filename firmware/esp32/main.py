import gc
import time
import network
from machine import Pin, SPI

try:
    import ujson as json
except ImportError:
    import json

try:
    import urequests as requests
except ImportError:
    import requests

import config
from mfrc522 import MFRC522

led = Pin(config.PIN_LED, Pin.OUT) if config.PIN_LED is not None else None
buzzer = Pin(config.PIN_BUZZER, Pin.OUT) if config.PIN_BUZZER is not None else None

if led:
    led.value(0)
if buzzer:
    buzzer.value(0)


def signal_pattern(count=1, on_ms=100, gap_ms=80):
    for i in range(count):
        if led:
            led.value(1)
        if buzzer:
            buzzer.value(1)
        time.sleep_ms(on_ms)
        if led:
            led.value(0)
        if buzzer:
            buzzer.value(0)
        if i < count - 1:
            time.sleep_ms(gap_ms)


def signal_success():
    # 1 beep jelas: kunjungan tercatat (201)
    signal_pattern(count=1, on_ms=250)


def signal_duplicate():
    # 2 beep pendek: cooldown 30 detik (409)
    signal_pattern(count=2, on_ms=70, gap_ms=70)


def signal_error():
    # 1 beep panjang: ditolak / gagal koneksi
    signal_pattern(count=1, on_ms=420)


def init_reader():
    try:
        return MFRC522(
            spi_id=config.SPI_ID,
            gpio_rst=config.PIN_RST,
            gpio_cs=config.PIN_CS,
        )
    except TypeError:
        pass

    try:
        return MFRC522(
            sck=config.PIN_SCK,
            mosi=config.PIN_MOSI,
            miso=config.PIN_MISO,
            rst=config.PIN_RST,
            cs=config.PIN_CS,
        )
    except TypeError:
        spi = SPI(
            config.SPI_ID,
            baudrate=1000000,
            polarity=0,
            phase=0,
            sck=Pin(config.PIN_SCK),
            mosi=Pin(config.PIN_MOSI),
            miso=Pin(config.PIN_MISO),
        )
        return MFRC522(spi, Pin(config.PIN_RST), Pin(config.PIN_CS))


def connect_wifi(max_wait_sec=15):
    wlan = network.WLAN(network.STA_IF)
    if wlan.isconnected():
        return wlan

    wlan.active(False)
    time.sleep_ms(200)
    wlan.active(True)

    print("[WiFi] Menghubungkan ke:", config.WIFI_SSID)
    wlan.connect(config.WIFI_SSID, config.WIFI_PASSWORD)

    start = time.time()
    while not wlan.isconnected() and (time.time() - start) < max_wait_sec:
        time.sleep_ms(400)

    if wlan.isconnected():
        print("[WiFi] Terhubung. IP:", wlan.ifconfig()[0])
    else:
        print("[WiFi] Gagal terhubung. Cek SSID 2.4 GHz & password.")

    return wlan


def format_uid(raw_uid):
    uid_bytes = raw_uid[:4] if len(raw_uid) == 5 else raw_uid
    return ":".join("{:02X}".format(b) for b in uid_bytes)


def read_uid(reader):
    (stat, _tag_type) = reader.request(reader.REQIDL)
    if stat != reader.OK:
        return None
    if hasattr(reader, "anticoll"):
        (stat, raw_uid) = reader.anticoll()
        if stat == reader.OK and raw_uid:
            return format_uid(raw_uid)
    elif hasattr(reader, "SelectTagSN"):
        (stat, raw_uid) = reader.SelectTagSN()
        if stat == reader.OK and raw_uid:
            return format_uid(raw_uid)
    return None


def send_scan(wlan, uid):
    if not wlan.isconnected():
        wlan = connect_wifi(max_wait_sec=8)
        if not wlan.isconnected():
            print("[API] Batal kirim, Wi-Fi terputus.")
            signal_error()
            return wlan

    payload = json.dumps({
        "uid": uid,
        "device_code": config.DEVICE_CODE,
    }).encode("utf-8")

    headers = {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "Authorization": "Bearer " + config.DEVICE_TOKEN,
    }

    res = None
    try:
        try:
            res = requests.post(
                config.API_URL,
                headers=headers,
                data=payload,
                timeout=config.HTTP_TIMEOUT_SECONDS,
            )
        except TypeError:
            res = requests.post(config.API_URL, headers=headers, data=payload)

        status = res.status_code
        try:
            body = res.json()
        except Exception:
            body = {}

        if status == 201:
            student_name = body.get("data", {}).get("student_name", "-")
            visited_at = body.get("data", {}).get("visited_at", "-")
            print("[OK 201] Tercatat:", student_name, "|", visited_at)
            signal_success()
        elif status == 409:
            print("[COOLDOWN 409] Tap duplikat dalam 30 detik:", uid)
            signal_duplicate()
        elif status == 404:
            print("[DITOLAK 404]", body.get("message", "UID / perangkat tidak terdaftar"))
            signal_error()
        elif status == 403:
            print("[DITOLAK 403]", body.get("message", "Mahasiswa / perangkat nonaktif"))
            signal_error()
        elif status == 401:
            print("[AUTH 401] DEVICE_TOKEN tidak valid.")
            signal_error()
        else:
            print("[HTTP {}]".format(status), body.get("message", "Respons tidak dikenal"))
            signal_error()
    except Exception as exc:
        print("[ERROR] Gagal menghubungi server:", exc)
        signal_error()
    finally:
        if res is not None:
            try:
                res.close()
            except Exception:
                pass
        gc.collect()

    return wlan


def main():
    print("=== LibraTrack ESP32 RFID Reader ===")
    print("Perangkat :", config.DEVICE_CODE)
    print("Endpoint  :", config.API_URL)

    wlan = connect_wifi()
    reader = init_reader()
    debounce_ms = int(config.LOCAL_DEBOUNCE_SECONDS * 1000)
    last_uid = None
    last_scan_ms = 0

    print("[READY] Tempelkan kartu RFID/NFC...")
    while True:
        try:
            uid = read_uid(reader)
            if uid:
                now_ms = time.ticks_ms()
                if uid == last_uid and time.ticks_diff(now_ms, last_scan_ms) < debounce_ms:
                    time.sleep_ms(100)
                    continue
                last_uid = uid
                last_scan_ms = now_ms
                print("\n[TAP] UID:", uid)
                wlan = send_scan(wlan, uid)
        except Exception as exc:
            print("[READER] Error:", exc)
            time.sleep_ms(300)

        time.sleep_ms(80)


if __name__ == "__main__":
    main()
