import network
import socket
import machine
import time
import utime
import urequests

# Function to connect to Wi-Fi
def connect_to_wifi(ssid, password):
    wlan = network.WLAN(network.STA_IF)
    wlan.active(True)

    networks = wlan.scan()
    if not networks:
        print("No networks found")
        return False

    print("Available Networks:")
    for i, net in enumerate(networks):
        net_ssid = net[0].decode('utf-8')
        print(f"{i+1}: {net_ssid}")

    while True:
        try:
            selected_index = int(input("Enter the index of the network to connect: "))
            if 1 <= selected_index <= len(networks):
                break
            else:
                print("Invalid index. Please try again.")
        except ValueError:
            print("Invalid input. Please enter a number.")

    selected_network = networks[selected_index - 1]
    selected_ssid = selected_network[0].decode('utf-8')

    print(f"Connecting to {selected_ssid}...")

    for _ in range(3):  # Retry connection up to 3 times
        wlan.connect(selected_ssid, password)
        start_time = utime.time()
        while not wlan.isconnected():
            if utime.time() - start_time > 20:  # Timeout after 20 seconds
                break
            utime.sleep(1)

        if wlan.isconnected():
            print("Connection successful.")
            print("IP Address:", wlan.ifconfig()[0])
            break
        else:
            print("Connection failed. Retrying...")

    if not wlan.isconnected():
        print("Failed to connect after multiple attempts.")
        return False

    return True

# Enter your Wi-Fi SSID and password here
wifi_ssid = "YOUR_WIFI_SSID"
wifi_password = "YOUR_WIFI_PASSWORD"

if connect_to_wifi(wifi_ssid, wifi_password):
    print("WiFi connected.")
else:
    print("Failed to connect to WiFi.")
    exit()

# Setup LEDs for Junction 1
red_pin_j1 = machine.Pin(8, machine.Pin.OUT)
yellow_pin_j1 = machine.Pin(6, machine.Pin.OUT)
green_pin_j1 = machine.Pin(9, machine.Pin.OUT)

# Setup LEDs for Junction 2
red_pin_j2 = machine.Pin(20, machine.Pin.OUT)
yellow_pin_j2 = machine.Pin(19, machine.Pin.OUT)
green_pin_j2 = machine.Pin(18, machine.Pin.OUT)

# Turn off all LEDs initially
red_pin_j1.value(0)
yellow_pin_j1.value(0)
green_pin_j1.value(0)
red_pin_j2.value(0)
yellow_pin_j2.value(0)
green_pin_j2.value(0)

def control_led(junction, light):
    if junction == 'j1':
        red_pin_j1.value(0)
        yellow_pin_j1.value(0)
        green_pin_j1.value(0)
        if light == 'red':
            red_pin_j1.value(1)
        elif light == 'yellow':
            yellow_pin_j1.value(1)
        elif light == 'green':
            green_pin_j1.value(1)
    elif junction == 'j2':
        red_pin_j2.value(0)
        yellow_pin_j2.value(0)
        green_pin_j2.value(0)
        if light == 'red':
            red_pin_j2.value(1)
        elif light == 'yellow':
            yellow_pin_j2.value(1)
        elif light == 'green':
            green_pin_j2.value(1)
        

# Create a web server
addr = socket.getaddrinfo('0.0.0.0', 80)[0][-1]
s = socket.socket()
s.bind(addr)
s.listen(1)

print('Listening on', addr)

while True:
    cl, addr = s.accept()
    print('Client connected from', addr)
    request = cl.recv(1024).decode()
    print('Request:', request)

    # Parse the request
    if 'GET /control?' in request:
        params = request.split(' ')[1].split('?')[1].split('&')
        junction = params[0].split('=')[1]
        light = params[1].split('=')[1]
        control_led(junction, light)
        response = 'HTTP/1.1 200 OK\r\nContent-Type: text/html\r\n\r\n'
        response += '<html><body><h1>LED Control</h1></body></html>'
        cl.send(response)
    cl.close()