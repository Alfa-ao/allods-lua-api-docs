---
description: Возвращает текущий список выбранных талантов маунта.
---

# mount.GetSelectedTalents

Возвращает текущий список выбранных талантов маунта.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
mount.GetSelectedTalents( mountId: ObjectId ): table | false
```

Функция извлекает и возвращает таблицу с идентификаторами талантов, которые в данный момент выбраны для указанного маунта. Если у маунта нет выбранных талантов или он не найден, возвращается `nil`. Выбор талантов осуществляется с помощью функции `mount.SelectTalents`. Изменение списка выбранных талантов сопровождается передачей события `EVENT_STABLE_MOUNT_TALENTS_CHANGED`.

## Список параметров

- **`mountId`** `(ObjectId)` - Уникальный идентификатор маунта, для которого необходимо получить список талантов.

## Возвращаемые значения

Возвращает `table of MountTalentId` или `false` - список идентификаторов ресурсов выбранных талантов маунта, индексация с `1`. Если в слоте таланта нет, то значение будет `false`

## Примеры

### Получение списка талантов экзо-маунта

```lua
local exoMountId = mount.GetExoMount()
local currentTalents = mount.GetSelectedTalents( exoMountId )
```

::: info Описание примера
В примере сначала извлекается идентификатор текущего экзо-маунта с помощью функции `mount.GetExoMount`. Затем для полученного идентификатора вызывается функция `mount.GetSelectedTalents`, которая возвращает таблицу с идентификаторами выбранных талантов.
:::

## Смотрите также

- [mount.SelectTalents](/api/category/mount/function.mount.SelectTalents)
- [mount.GetExoMount](/api/category/mount/function.mount.GetExoMount)
- [EVENT_STABLE_MOUNT_TALENTS_CHANGED](/api/events/events.EVENT_STABLE_.md#event-stable-mount-talents-changed)