<?php

namespace App\Enums;

enum InventoryStatus: string
{
    case Pending = 'pending';
    case InStock = 'in_stock';
    case PartialStock = 'partial_stock';
    case OutOfStock = 'out_of_stock';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InStock => 'In Stock',
            self::PartialStock => 'Partial Stock',
            self::OutOfStock => 'Out of Stock',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Pending => '⏳',
            self::InStock => '✅',
            self::PartialStock => '⚠️',
            self::OutOfStock => '❌',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-gray-100 text-gray-700',
            self::InStock => 'bg-green-100 text-green-800',
            self::PartialStock => 'bg-yellow-100 text-yellow-800',
            self::OutOfStock => 'bg-red-100 text-red-800',
        };
    }

    public static function fromQuantities(float $required, float $available): self
    {
        if ($available <= 0) {
            return self::OutOfStock;
        }

        if ($available >= $required) {
            return self::InStock;
        }

        return self::PartialStock;
    }
}
