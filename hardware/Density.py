import utime
import network
import urequests
import machine

# Define GPIO pins for the traffic lights and IR sensors for junction A
red_pin_j1 = machine.Pin(8, machine.Pin.OUT)
yellow_pin_j1 = machine.Pin(6, machine.Pin.OUT)
green_pin_j1 = machine.Pin(9, machine.Pin.OUT)
sensor1_pin_j1 = machine.Pin(21, machine.Pin.IN)
sensor2_pin_j1 = machine.Pin(17, machine.Pin.IN)

# Define GPIO pins for the traffic lights and IR sensors for junction B
red_pin_j2 = machine.Pin(20, machine.Pin.OUT)
yellow_pin_j2 = machine.Pin(19, machine.Pin.OUT)
green_pin_j2 = machine.Pin(18, machine.Pin.OUT)
sensor3_pin_j2 = machine.Pin(11, machine.Pin.IN)
sensor4_pin_j2 = machine.Pin(10, machine.Pin.IN)

# Function to set the lights for junction A
def set_light_j1(red, yellow, green):
    red_pin_j1.value(red)
    yellow_pin_j1.value(yellow)
    green_pin_j1.value(green)

# Function to set the lights for junction B
def set_light_j2(red, yellow, green):
    red_pin_j2.value(red)
    yellow_pin_j2.value(yellow)
    green_pin_j2.value(green)

# Initial state: no light on for both junctions
set_light_j1(1, 0, 0)
set_light_j2(1, 0, 0)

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

while True:
    # Check density at junction A
    if sensor1_pin_j1.value() == 0 and sensor2_pin_j1.value() == 0:
        print("High Density at Junction A")
        set_light_j1(0, 0, 1)  # Set lights to green for junction A
        junction_A_density = "high"
        traffic1_state = "green"
    elif sensor1_pin_j1.value() == 1 and sensor2_pin_j1.value() == 0:
        print("Low Density at Junction A")
        set_light_j1(0, 0, 1)  # Set lights to green for junction A
        junction_A_density = "low"
        traffic1_state = "green"
    else:
        set_light_j1(1, 0, 0)  # Set lights to red for junction A
        junction_A_density = "-"
        traffic1_state = "red"

    # Check density at junction B
    if sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 0:
        print("High Density at Junction B")
        set_light_j2(0, 0, 1)  # Set lights to green for junction B
        junction_B_density = "high"
        traffic2_state = "green"
    elif sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 1:
        print("Low Density at Junction B")
        set_light_j2(0, 0, 1)  # Set lights to green for junction B
        junction_B_density = "low"
        traffic2_state = "green"
    else:
        set_light_j2(1, 0, 0)  # Set lights to red for junction B
        junction_B_density = "-"
        traffic2_state = "red"

    # Check if both junctions have cars and prioritize based on density
    if (sensor1_pin_j1.value() == 0 and sensor2_pin_j1.value() == 0 and
            sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 0):
        # Both junctions have high density
        if sensor1_pin_j1.value() == 0 and sensor2_pin_j1.value() == 0:
            set_light_j2(1, 0, 0)  # Set lights to red for junction B
            utime.sleep(2)  # Allow junction with higher density (A) to clear
            traffic2_state = "red"
            set_light_j1(0, 0, 1)  # Set lights to green for junction A
            utime.sleep(2)
            traffic1_state = "green"
        elif sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 0:
            set_light_j1(1, 0, 0)  # Set lights to red for junction A
            utime.sleep(2)  # Allow junction with higher density (B) to clear
            traffic1_state = "red"
            set_light_j2(0, 0, 1)  # Set lights to green for junction B
            utime.sleep(2)
            traffic2_state = "green"

    if (sensor1_pin_j1.value() == 1 and sensor2_pin_j1.value() == 0 and
            sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 1):
        # Both junctions have low density
        if sensor1_pin_j1.value() == 1 and sensor2_pin_j1.value() == 0:
            set_light_j2(1, 0, 0)  # Set lights to red for junction B
            traffic2_state = "red"
            utime.sleep(2)  # Allow junction with low density (A) to clear
            set_light_j1(0, 0, 1)  # Set lights to green for junction A
            traffic1_state = "green"
            utime.sleep(2)
        elif sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 1:
            set_light_j1(1, 0, 0)  # Set lights to red for junction A
            traffic1_state = "red"
            utime.sleep(2)  # Allow junction with low density (B) to clear
            set_light_j2(0, 0, 1)  # Set lights to green for junction B
            traffic2_state = "green"
            utime.sleep(2)

    # Check if one junction has higher density while the other has lower density
    if (sensor1_pin_j1.value() == 0 and sensor2_pin_j1.value() == 0 and
            sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 1):
        # Junction A has higher density, Junction B has lower density
        set_light_j1(0, 0, 1)  # Set lights to green for junction A
        traffic1_state = "red"
        set_light_j2(1, 0, 0)  # Set lights to red for junction B
        traffic2_state = "green"
        utime.sleep(2)  # Allow junction with higher density (A) to clear
    elif (sensor1_pin_j1.value() == 1 and sensor2_pin_j1.value() == 0 and
            sensor3_pin_j2.value() == 0 and sensor4_pin_j2.value() == 0):
        # Junction A has lower density, Junction B has higher density
        set_light_j1(1, 0, 0)  # Set lights to red for junction A
        traffic1_state = "red"
        set_light_j2(0, 0, 1)  # Set lights to green for junction B
        traffic2_state = "green"
        utime.sleep(2)  # Allow junction with higher density (B) to clear

    # Send data to server
    data = {
        "junction_A_density": junction_A_density,
        "junction_B_density": junction_B_density,
        "traffic1_state": traffic1_state,
        "traffic2_state": traffic2_state
    }
    server_url = "http://192.168.43.46/project/store_data.php"
    try:
        response = urequests.post(server_url, json=data)
        print("Data sent to server. Response:")
        print(response.text)
    except Exception as e:
        print("Error sending data to server:", e)

    utime.sleep(10)  # Wait for 10 seconds before next iteration
