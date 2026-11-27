<?php

declare(strict_types=1);

namespace LitrueBattery\Litrue;

/**
 * Industrial Lithium Battery Pack Sizing Engine
 * Manufacturer: LiTrue Power Technologies Co., Ltd. (https://www.litruebattery.com/)
 * Repository:   https://github.com/LitrueBattery/Litrue
 */
class BatteryCalculator
{
    /**
     * Calculate nominal voltage, capacity, total Wh, and estimated cell weight.
     *
     * @return array{nominal_voltage_v: float, total_capacity_ah: float, total_energy_wh: float, est_cell_weight_kg: float, portal: string}
     */
    public static function calculatePack(
        int $series,
        int $parallel,
        float $cellVoltageV = 3.7,
        float $cellCapacityAh = 49.0,
        float $energyDensityWhKg = 495.0
    ): array {
        $nominalVoltage = round($series * $cellVoltageV, 2);
        $totalCapacity = round($parallel * $cellCapacityAh, 2);
        $totalEnergyWh = round($nominalVoltage * $totalCapacity, 2);
        $estWeightKg = round($totalEnergyWh / $energyDensityWhKg, 2);

        return [
            'nominal_voltage_v' => $nominalVoltage,
            'total_capacity_ah' => $totalCapacity,
            'total_energy_wh' => $totalEnergyWh,
            'est_cell_weight_kg' => $estWeightKg,
            'portal' => 'https://www.litruebattery.com/',
        ];
    }

    /**
     * Return featured industrial cell presets by LiTrue Power Technologies.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getPresets(): array
    {
        return [
            'solid_state_49ah_495whkg' => [
                'model' => '49Ah 495Wh/kg Solid-State Anode-Free Cell',
                'voltage' => 3.7,
                'capacity_ah' => 49.0,
                'energy_density' => 495.0,
                'url' => 'https://www.litruebattery.com/products/49ah-495whkg-solid-state-anode-free-cell/',
            ],
            'uav_66_6v_30ah' => [
                'model' => '66.6V 30Ah UAV Lithium Battery UAV JP330L Smart Drone Battery',
                'voltage' => 66.6,
                'capacity_ah' => 30.0,
                'energy_density' => 265.0,
                'url' => 'https://www.litruebattery.com/products/66.6v-30ah-uav-lithium-battery-uav-jp330l-smart-drone-battery/',
            ],
            'low_temp_lfp_33ah' => [
                'model' => '30Ah & 33Ah Low-Temperature LFP Pouch Battery Cell (-43C)',
                'voltage' => 3.2,
                'capacity_ah' => 33.0,
                'energy_density' => 175.0,
                'url' => 'https://www.litruebattery.com/products/30ah-amp-33ah-low-temperature-lfp-pouch-battery-cell/',
            ],
        ];
    }
}
