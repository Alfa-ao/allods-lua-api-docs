---
description: Возвращает постоянный числовой идентификатор для сериализуемого ресурса.
---

# common.GetIntIdFromResource

Возвращает постоянный числовой идентификатор для сериализуемого ресурса.

<Badge type="success" text="18.0.0" />

## Описание

```lua
common.GetIntIdFromResource( resourceId: ResourceId ): number|nil
```

Не все типы ресурсов имеют числовой идентификатор, при отсутствии функция возвращает `nil`. Является обратной функцией для `common.GetResourceFromIntId`. Эквивалентно методу `ResourceId:GetIntId()`.

## Список параметров

- **`resourceId`** `(ResourceId)` - Идентификатор ресурса (любой наследник).

## Возвращаемые значения

Возвращает `number(int32_t)` - числовой идентификатор ресурса при наличии, или `nil` при отсутствии.

## Примеры

```lua
local resourceIntId = common.GetIntIdFromResource( resourceId )
if resourceIntId then
    LogInfo( "Resource id:", resourceIntId )
else
    LogInfo( "No resource id" )
end
```

## Смотрите также

- [common.GetResourceFromIntId](/api/category/common/function.common.GetResourceFromIntId.md)
- [ResourceId:GetIntId](/api/category/ResourceId/method.GetIntId.md)