---
description: Расшаривает умения и заклинания главного игрока для использования альтом.
---

# remort.ChooseSharedAbilities

Расшаривает умения и заклинания главного игрока для использования альтом.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
remort.ChooseSharedAbilities( abilities: table )
```

Функция расшаривает умения и заклинания главного игрока для использования альтом.

## Список параметров

- **`abilities`** `(table of (AbilityId|SpellId))` - список (индексированный с `1`) умений и заклинаний для расшаривания.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Выбор умений и заклинаний для расшаривания

```lua
local allAbilities = remort.GetAbilitiesForSharing()
local selectedAblilities = {}

if allAbilities[ 1 ] then
    table.insert( selectedAblilities, allAbilities[ 1 ].spellId or allAbilities[ 1 ].abilityId )
end

if allAbilities[ 2 ] then
    table.insert( selectedAblilities, allAbilities[ 2 ].spellId or allAbilities[ 2 ].abilityId )
end

remort.ChooseSharedAbilities( selectedAblilities )
```

## Смотрите также

- [remort.GetAbilitiesForSharing](/api/category/remort/function.remort.GetAbilitiesForSharing.md)