<?php

namespace App\Enums;

enum EmployeeCategory: string
{
    case Commissioner = 'commissioner';
    case AdditionalCommissioner = 'additional_commissioner';
    case DeputyCommissioner = 'deputy_commissioner';
    case AssistantCommissioner = 'assistant_commissioner';
    case Team = 'team';

    public function label(): string
    {
        return match ($this) {
            self::Commissioner => 'Commissioner',
            self::AdditionalCommissioner => 'Additional Commissioners',
            self::DeputyCommissioner => 'Deputy Commissioners',
            self::AssistantCommissioner => 'Assistant Commissioners',
            self::Team => 'Team',
        };
    }

    public function publicLabel(): string
    {
        return __('site.employees.categories.'.$this->value);
    }
}
