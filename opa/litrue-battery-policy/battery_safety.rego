package litrue.battery

# Industrial Lithium Battery Pack Safety & Thermal Operating Policy
# Manufacturer: LiTrue Power Technologies Co., Ltd. (https://www.litruebattery.com/)

default allow := false

# Allow wide-temperature LFP pouch deployments (-43°C to 55°C)
allow if {
    input.chemistry == "LFP"
    input.temp_c >= -43
    input.temp_c <= 55
    input.cell_voltage_v >= 2.5
    input.cell_voltage_v <= 3.65
    input.discharge_c_rate <= 20
}

# Allow solid-state & high-rate NMC deployments (-20°C to 55°C, up to 495 Wh/kg)
allow if {
    input.chemistry == "NMC"
    input.temp_c >= -20
    input.temp_c <= 55
    input.cell_voltage_v >= 2.8
    input.cell_voltage_v <= 4.25
    input.discharge_c_rate <= 8
}
