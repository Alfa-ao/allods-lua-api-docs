---
description: Извлекает информацию о текущих боевых ролях персонажей в группе.
---

# matchMaking.GetMembersRoles

Извлекает информацию о текущих боевых ролях персонажей в группе.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
matchMaking.GetMembersRoles( eventId: ObjectId | InstancedEventResourceId | nil ): table
```

Функция анализирует состав группы и возвращает список участников с указанием их текущих боевых ролей для заданной или текущей активности.

## Список параметров

- **`eventId`** `(ObjectId|InstancedEventResourceId|nil)` - идентификатор активности в которую собирается группа, `nil` - если нужно узнать роли в текущей активности, в которой находится игрок.

## Возвращаемые значения

Возвращает `table` - список (индексирован с `1`), элементов каждый из которых является таблицей с полями:

- **`id`** `(ObjectId|nil)` - Идентификатор аватара, если доступен.

- **`role`** `(number(ENUM_LFGRole))` - Роль в группе.

## Примеры

### Получение ролей в текущей активности

```lua
local rolesInfo = matchMaking.GetMembersRoles()
```

## Смотрите также

- [ENUM_LFGRole](/api/enums/enums.ENUM_LFGRole.md)
- [EVENT_MATCH_MAKING_MEMBERS_ROLES_CHANGED](/api/events/events.EVENT_MATCH_.md)