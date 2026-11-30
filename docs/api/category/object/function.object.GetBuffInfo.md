---
description: Возвращает информацию о бафе или его ресурсе.
---

# object.GetBuffInfo

Возвращает информацию о бафе или его ресурсе.

[<Badge type="warning" text="17.0.01.41" />](/changelog/17.0.0.md#17.0.0-object.GetBuffProducer) <Badge type="warning" text="18.0.0" />

## Описание

```lua
object.GetBuffInfo( id: ObjectId | BuffId, includeResourceInfo: boolean | nil, onlyResourceInfo: boolean | nil ): table | nil
```

Функция извлекает и возвращает детальную информацию о бафе. В качестве идентификатора может выступать как ID экземпляра бафа, так и ID ресурса бафа. Набор информации для ресурса бафа является подмножеством набора информации для экземпляра бафа.

## Список параметров

- **`id`** `(ObjectId|BuffId)` - Идентификатор экземпляра (должен быть валидным) или ресурса бафа.

- **`includeResourceInfo`** `(boolean|nil)` - Включать ли информацию о ресурсе бафа при получении информации о экземпляре бафа. По умолчанию `true`.

- **`onlyResourceInfo`** `(boolean|nil)` - Включать только информацию о ресурсе бафа при получении информации о экземпляре бафа. По умолчанию `false`.

## Возвращаемые значения

Возвращает `table` | `nil` - информация о бафе или `nil` при ошибке. Таблица содержит следующие поля:


Доступны как для ресурса, так и для экземпляра бафа:

- **`buffId`** `(BuffId)` - ID ресурса бафа.

- **`name`** `(WString)` - имя бафа.

- **`sysName`** `(string)` - внутреннее имя бафа, соответствующее поле в базе для бафа - `sysUIScriptName`.

- **`texture`** `(UITextureId)` - идентификатор текстуры для иконки бафа.

- **`isStackable`** `(boolean)` - стекается баф или нет.

- **`stackLimit`** `(number)` - максимальное количество бафов данного типа.

- **`isPositive`** `(boolean)` - `true`, если баф позитивный.

- **`isGradual`** `(boolean)` - `true`, если стэки бафа спадают по одному.

- **`canDetach`** `(boolean)` - можно ли скликивать такой баф.

- **`isNeedVisualizeDuration`** `(boolean)` - нужно ли показывать duration.

- **`priority`** `(number(ENUM_UIBuffPriority_*))` - приоритет отображения бафа в интерфейсе.

- **`groups`** `(table(hash_map<string, true>))` - таблица групп бафа. Ключ - системное имя группы, значение - `true`. Безымянные группы не учитываются.

- **`gainSpells`** `(table[1] of SpellId)` - список заклинаний, которые усиливает данный баф; таблица индексированная с `1`.


Доступны как для ресурса, так и для экземпляра бафа, но реализация отличается.

- **`isNeedVisualize`** `(boolean)` - нужно ли показывать этот баф в панели бафов. Если `false` для ресурса, то `false` для всех экземпляров. Обратное неверно.


Доступны только для экземпляра бафа

- **`id`** `(ObjectId)` - ID объекта бафа.

- **`ownerId`** `(ObjectId|nil)` - ID объекта, на котором висит баф, если такой объект есть.

- **`casterId`** `(ObjectId|nil)` - идентификатор объекта, повесившего баф, если его можно получить. Может ссылаться на невалидный объект (если исчез после создания бафа).

- **`stackCount`** `(number)` - может быть количеством одинаковых бафов, уровнем бафа или аналогичной информацией.

- **`durationMs`** `(number)` - полное время действия бафа.

- **`remainingMs`** `(number)` - время до окончания действия бафа.

Только для `DEVELOPER_CLIENT`

- **`debugName`** `(string)` - отладочная информация (путь до файла). 

- **`debugGroups`** `(table)` - отладочная информация (путь до файла группы).

## Примеры

### Обработка события добавления бафа

```lua
function buffManager:OnAddBuff( eventData )
    if not self.trackedObjects[ eventData.objectId ] then
        return
    end
    if not self.resourceCache[ eventData.resourceId ] then
        self.resourceCache[ eventData.resourceId ] = object.GetBuffInfo( eventData.resourceId )
    end
    self:AddBuff( eventData.objectId, object.GetBuffInfo( eventData.buffId, false ) )
end

function buffManager:GetActiveEventHandlers()
    return {
        { self.OnAddBuff, "EVENT_OBJECT_BUFF_ADDED", { isNeedVisualize = true }, { cfilter = true } },
        ...
    }
end
```

## Смотрите также

- [EVENT_OBJECT_BUFF_ADDED](/api/events/events.EVENT_OBJECT_.md#event-object-buff-added)