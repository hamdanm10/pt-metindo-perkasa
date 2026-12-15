<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * The animation shown for a step of a plating line. Each case is one station of the line (a tank, a rinse, an oven,
 * the hoist), and an admin picks it per step in the process form. The drawings live in the `process.step-animation`
 * Blade component, one scene per station: several cases share a scene and differ only by `tone()` (the metal or the
 * colour of the bath), so the library stays small while every step of the ten reference processes has its own look.
 * A step without an animation has none.
 */
enum StepAnimation: string
{
    case Loading = 'loading';
    case Unloading = 'unloading';
    case SoakClean = 'soak_clean';
    case ElectroClean = 'electro_clean';
    case AcidElectroClean = 'acid_electro_clean';
    case RinseCity = 'rinse_city';
    case RinseRo = 'rinse_ro';
    case UltrasonicRinse = 'ultrasonic_rinse';
    case HotRinse = 'hot_rinse';
    case DragOut = 'drag_out';
    case AcidPickling = 'acid_pickling';
    case Activation = 'activation';
    case Etching = 'etching';
    case Neutralization = 'neutralization';
    case Catalyst = 'catalyst';
    case PlatingCopper = 'plating_copper';
    case PlatingNickel = 'plating_nickel';
    case PlatingChrome = 'plating_chrome';
    case PlatingHardChrome = 'plating_hard_chrome';
    case PlatingZinc = 'plating_zinc';
    case PlatingTin = 'plating_tin';
    case ElectrolessNickel = 'electroless_nickel';
    case Anodizing = 'anodizing';
    case Coloring = 'coloring';
    case Sealing = 'sealing';
    case PassivationBlue = 'passivation_blue';
    case PassivationYellow = 'passivation_yellow';
    case PassivationBlack = 'passivation_black';
    case Phosphating = 'phosphating';
    case ProtectiveCoat = 'protective_coat';
    case SpinDry = 'spin_dry';
    case Drying = 'drying';

    /**
     * The drawing this case uses.
     */
    public function scene(): string
    {
        return match ($this) {
            self::Loading, self::Unloading => 'hoist',
            self::SoakClean, self::Activation, self::Etching, self::Neutralization, self::Catalyst, self::AcidPickling => 'dip',
            self::ElectroClean, self::AcidElectroClean => 'electro-clean',
            self::RinseCity, self::RinseRo => 'rinse',
            self::UltrasonicRinse => 'ultrasonic',
            self::HotRinse, self::ElectrolessNickel => 'heated',
            self::DragOut => 'drag-out',
            self::PlatingCopper, self::PlatingNickel, self::PlatingChrome, self::PlatingHardChrome, self::PlatingZinc, self::PlatingTin, self::Anodizing => 'plating',
            self::Coloring, self::Sealing => 'pores',
            self::PassivationBlue, self::PassivationYellow, self::PassivationBlack, self::Phosphating, self::ProtectiveCoat => 'coat',
            self::SpinDry => 'spin-dry',
            self::Drying => 'dryer',
        };
    }

    /**
     * The look of the scene: the colour of the bath and of what lands on the part.
     */
    public function tone(): string
    {
        return match ($this) {
            self::SoakClean => 'soak',
            self::ElectroClean => 'electro',
            self::AcidElectroClean => 'pickle',
            self::Activation => 'activation',
            self::Etching => 'etching',
            self::Neutralization => 'neutral',
            self::Catalyst => 'catalyst',
            self::AcidPickling => 'pickle',
            self::RinseCity => 'city',
            self::RinseRo => 'ro',
            self::HotRinse => 'hot',
            self::ElectrolessNickel => 'electroless',
            self::PlatingCopper => 'copper',
            self::PlatingNickel => 'nickel',
            self::PlatingChrome => 'chrome',
            self::PlatingHardChrome => 'hardchrome',
            self::PlatingZinc => 'zinc',
            self::PlatingTin => 'tin',
            self::Anodizing => 'anodize',
            self::Coloring => 'color',
            self::Sealing => 'seal',
            self::PassivationBlue => 'blue',
            self::PassivationYellow => 'yellow',
            self::PassivationBlack => 'black',
            self::Phosphating => 'phosphate',
            self::ProtectiveCoat => 'oil',
            self::Loading => 'load',
            self::Unloading => 'unload',
            default => 'plain',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $case): string => $case->value, self::cases());
    }
}
