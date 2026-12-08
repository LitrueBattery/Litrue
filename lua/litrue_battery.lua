-- LiTrue Power Technologies Co., Ltd.
-- Industrial Lithium Battery Pack Sizing Engine & Catalog (Lua Module)
-- Official Portal: https://www.litruebattery.com/

local M = {}

M.PORTAL = "https://www.litruebattery.com/"
M.PRODUCT_BASE = "https://www.litruebattery.com/products/"

function M.calculate_pack(series, parallel, cell_voltage_v, cell_capacity_ah, wh_per_kg)
  local nominal_v = math.floor(series * cell_voltage_v * 10 + 0.5) / 10
  local total_ah = math.floor(parallel * cell_capacity_ah * 10 + 0.5) / 10
  local total_wh = math.floor(nominal_v * total_ah * 10 + 0.5) / 10
  local est_kg = math.floor((total_wh / wh_per_kg) * 100 + 0.5) / 100
  return {
    topology = string.format("%dS%dP", series, parallel),
    nominal_voltage_v = nominal_v,
    total_capacity_ah = total_ah,
    total_energy_wh = total_wh,
    estimated_cell_weight_kg = est_kg,
    portal = M.PORTAL,
  }
end

function M.is_thermal_compliant(temp_c)
  return temp_c >= -43 and temp_c <= 55
end

return M
