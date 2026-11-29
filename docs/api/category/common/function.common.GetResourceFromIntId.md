---
description: Возвращает ресурс по его постоянному числовому идентификатору.
---

# common.GetResourceFromIntId

Возвращает ресурс по его постоянному числовому идентификатору.

<Badge type="success" text="18.0.0" />

## Описание

```lua
common.GetResourceFromIntId( resourceIntId: number ): userdata
```

Функция позволяет получить объект ресурса, зная его целочисленный ID. Если ресурс с таким идентификатором отсутствует, возвращается `nil`. Является обратной функцией для `common.GetIntIdFromResource`.

## Список параметров

- **`resourceIntId`** `(number)` - Постоянный числовой идентификатор ресурса (int32_t > 0).

## Возвращаемые значения

Возвращает `userdata` или `nil` - идентификатор ресурса при наличии, иначе `nil`.

## Примеры

### Получение ресурса по числовому ID

```lua
local resourceId = common.GetResourceFromIntId( resourceIntId )
if resourceId then
    LogInfo( "Resource:", resourceId )
else
    LogInfo( "No resource found" )
end
```

## Смотрите также

- [common.GetIntIdFromResource](/api/category/common/function.common.GetIntIdFromResource.md)