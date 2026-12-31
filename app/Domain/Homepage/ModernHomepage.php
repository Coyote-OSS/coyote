<?php
namespace Coyote\Domain\Homepage;

/**
 * User's choice of the rebranded homepage. Users who did not choose
 * follow the default, so changing it affects only them.
 */
enum ModernHomepage: string {
    case Enabled = 'enabled';
    case Disabled = 'disabled';
    case Default = 'default';

    private const bool ENABLED_BY_DEFAULT = true;

    public static function fromSetting(?string $setting): self {
        return self::tryFrom($setting ?? '') ?? self::Default;
    }

    public function isEnabled(): bool {
        return match ($this) {
            self::Enabled  => true,
            self::Disabled => false,
            self::Default  => self::ENABLED_BY_DEFAULT,
        };
    }

    public function label(): string {
        return match ($this) {
            self::Enabled  => 'Włączona',
            self::Disabled => 'Wyłączona',
            self::Default  => self::ENABLED_BY_DEFAULT ? 'Domyślna (włączona)' : 'Domyślna (wyłączona)',
        };
    }
}
