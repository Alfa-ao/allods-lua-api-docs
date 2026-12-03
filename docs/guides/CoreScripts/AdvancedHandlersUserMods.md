---
outline: deep
title: AdvancedHandlersUserMods
description: Документация по библиотеке управления событиями и реакциями AdvancedHandlersUserMods.lua
---

# AdvancedHandlersUserMods.lua

## Общее описание

`AdvancedHandlers.lua` (и `AdvancedHandlersUserMods.lua`) - библиотека управления событиями и реакциями. Реализует гибкое управление, удобную и оптимизированную регистрацию и фильтрацию.

Предоставляет пару классов: `advEvent` и `advReaction` для событий и реакций соответственно. Оба регистрируются как библиотеки в `WidgetCore`.

### Подключение в UIAddon

```xml
<?xml version="1.0" encoding="UTF-8"?>
<UIAddon>
    <ScriptFileRefs>
        <Item href="/Mods/SampleCommon/CoreScripts/ClassesImplementation.lua" />
        <Item href="/Mods/SampleCommon/CoreScripts/AdvancedHandlersUserMods.lua" />
    </ScriptFileRefs>
</UIAddon>
```

## Класс advEvent (События)

### Методы advEvent

#### Регистрация и дерегистрация

`advEvent.RegisterEventHandler( self, handler, sysEvent, [filter = nil], [flags = nil] )` - зарегистрировать обработчик события.

Параметры:
- `self`: `table` or `false` - контекст вызова обработчика, подробнее в разделе [О контексте](#о-контексте-self)
- `handler`: `function` - обработчик события
- `sysEvent`: `string` - непустое имя события
- `filter`: `table (eventFilter)` or `nil` - фильтр события
- `flags`: `table (eventFlags)` or `nil` - флаги конфигурации

Не возвращает значений.

`advEvent.UnRegisterEventHandler( self, handler, sysEvent, [filter = nil], [flags = nil] )` - дерегистрировать обработчик события.
Функция является обратной по отношению к `RegisterEventHandler`, параметры идентичны.
Дерегистрация обязана совпадать с регистрацией по всем параметрам, включая флаги.

`advEvent.RegisterEventHandlers( self, eventsTable )` - множественная версия регистрации.
- `eventsTable`: `table (index from 1) of tables (eventRegisterData)`

`advEvent.UnRegisterEventHandlers( self, eventsTable )` - множественная версия дерегистрации, параметры идентичны.

Поля записи `eventRegisterData` соответствуют параметрам `RegisterEventHandler`:

| Индекс | Параметр |
| --- | --- |
| `[1]` | `handler` |
| `[2]` | `sysEvent` |
| `[3]` | `filter` |
| `[4]` | `flags` |

```lua
-- Пример регистрации одиночного обработчика
local function OnMyEvent( eventData )
    LogInfo( "Событие получено: ", eventData )
end

-- Контекст не передается (false), фильтр отсутствует, флаги отсутствуют
advEvent.RegisterEventHandler( false, OnMyEvent, "SCRIPT_MY_EVENT" )

-- Пример множественной регистрации
local handlersTable = {
    { OnMyEvent, "SCRIPT_MY_EVENT" },
    { OnAnotherEvent, "SCRIPT_ANOTHER_EVENT" }
}
advEvent.RegisterEventHandlers( false, handlersTable )

-- Дерегистрация
advEvent.UnRegisterEventHandler( false, OnMyEvent, "SCRIPT_MY_EVENT" )
advEvent.UnRegisterEventHandlers( false, handlersTable )
```

#### Отправка событий

`advEvent:SendEvent( sysEvent, [eventData = {}] )` - послать глобальное событие.
- В пользовательских аддонах событие будет послано всем пользовательским аддонам.
- В системных аддонах событие будет послано всем системным аддонам.
- Отправка глобального события - асинхронная операция, обработка произойдет через какое-то время.
- `sysEvent`: `string`, рекомендуется имя вида `SCRIPT_[A-Z_]*`.
- `eventData`: `table` or `nil`, при `nil` отправляется пустая таблица.

`advEvent:SendEventUserMods( sysEvent, [eventData = {}] )` - послать глобальное событие пользовательским аддонам.
Всегда посылает событие всем пользовательским аддонам, в остальном идентично `SendEvent`.

`advEvent:SendEventLocal( sysEvent, [eventData = {}] )` - послать локальное событие самому себе.
- Отправка локального события - синхронная операция, обработка происходит в момент отправки.
- `sysEvent`: `string`, рекомендуется имя вида `SCRIPT_LOCAL_[A-Z_]*`.
- `eventData`: `any` or `nil`, при `nil` отправляется пустая таблица, иначе данные уходят "как есть".
- Настоятельно рекомендуется использовать таблицу в качестве данных, иное может привести к неожиданному поведению.
- Настоятельно НЕ рекомендуется иметь в таблице данных циклические ссылки на саму себя, это может сломать фильтрацию.
- Обработчики локальных событий регистрируются с флагом `_local`.

Ограничения таблицы данных для глобальных событий:
- Не должна являться `TWidget`.
- Не должна иметь метатаблицы.
- Не должна ссылаться на саму себя на всех уровнях вложенности.
- Допустимые типы ключей: `number`, `string` (не более 500 байт).
- Допустимые типы значений: `boolean`, `number`, `string` (не более 60000 байт), `table` (с теми же ограничениями), `userdata`.
- Максимальная глубина вложенности таблиц: 8.
- Максимальное количество ключей (включая вложенные таблицы): 1024.

::: warning {no-title}
Методы отправки объявлены через `:`, контекст занимает первый параметр даже несмотря на то, что не используется.
Вызов `advEvent.SendEvent( "SCRIPT_MY_EVENT", data )` ошибочен: имя события попадет в `self`.
Корректные формы: `advEvent:SendEvent( "SCRIPT_MY_EVENT", data )` либо `advEvent.SendEvent( false, "SCRIPT_MY_EVENT", data )`.
:::

```lua
-- Отправка глобального события
advEvent:SendEvent( "SCRIPT_MY_EVENT", { value = 42, name = "test" } )

-- Отправка события только пользовательским аддонам
advEvent:SendEventUserMods( "SCRIPT_USER_EVENT", { data = true } )

-- Отправка локального события (своему окружению)
advEvent:SendEventLocal( "SCRIPT_LOCAL_MY_EVENT", { localData = 1 } )
```

#### Кадровые и отложенные вызовы

::: tip {no-title}
Функция `advEvent.DeferredCall` аналог [common.DelayedCall](/api/category/common/function.common.DelayedCall.md)
:::

`advEvent.TriggerFrameHandler( self, handler )` - выполнить обработчик в конце текущего кадра.
- Нельзя вызывать находясь в обработчике события кадра (в том числе вызванном в результате `TriggerFrameHandler`).
- Независимо от количества вызовов триггера обработчик будет вызван один раз.
- `handler`: `function` - обработчик события кадра.

`advEvent.DeferredCall( self, handler, delayMs, [...] )` - выполнить обработчик с задержкой.
- `handler`: `function` - обработчик.
- `delayMs`: `number (int64)` - задержка в миллисекундах, должна быть строго больше 0.
- `[...]`: от 0 до 10 произвольных параметров, будут переданы в обработчик.
- Захват closure произойдет в момент вызова `DeferredCall`.
- Возвращает `callId` - значение для отмены через `CancelDeferredCall`.

`advEvent:CancelDeferredCall( callId )` - отменить выполнение обработчика с задержкой.
Если обработчик уже успел выполниться, то функция ничего не делает (в нативном API поведение не определено).

```lua
-- Выполнение в конце текущего кадра
advEvent.TriggerFrameHandler( false, function( elapsedMs, timeMs )
    LogInfo( "Кадр отрисован" )
end )

-- Отложенный вызов
local callId = advEvent.DeferredCall( false, function( msg )
    LogInfo( "Отложенное сообщение: ", msg )
end, 1000, "Привет через секунду" )

-- Отмена отложенного вызова
advEvent:CancelDeferredCall( callId )
```

### Фильтрация событий

Библиотека поддерживает фильтрацию событий.
- Количество реально зарегистрированных обработчиков минимизируется (не более одного на событие, если не используется `cfilter`).
- Дерево фильтров обходится оптимизированно.
- Число фильтров не ограничено (в клиенте ограничение - не более 512 на аддон).
- Поддерживается фильтрация по ключам: `string`.
- Поддерживается фильтрация по значениям: `boolean`, `number`, `string`, `indexable userdata`.
- `userdata` сравнивается по значению.
- Принцип фильтрации совпадает с клиентским.

::: warning {no-title}
Минимизация обработчиков может вызвать нежелательное обобщение для персональных событий, требуется внимание.
`WString` НЕ является indexable userdata и не поддерживается!
:::

```lua
-- Фильтр по ключу и значению
local filter = {
    name = ADDON_NAME,
    state = ADDON_STATE_UNLOADING
}

advEvent.RegisterEventHandler( 
    false, 
    OnAddonLoadStateChanged, 
    "EVENT_ADDON_LOAD_STATE_CHANGED", 
    filter, 
    { cfilter = true } 
)
```

### Флаги advEvent

Флаги определяют специальные опции для конкретного обработчика. Представляются в виде таблицы `key-boolean`.

`cfilter` (по умолчанию `false`) - использовать клиентскую фильтрацию события.
- Для одного и того же события крайне НЕ рекомендуется совмещать обработчики с разным состоянием данного флага: бессмысленно и вредно для производительности, такие кейсы не тестируются.
- В клиенте может быть не более 512 клиентских фильтров на аддон.
- Для случаев когда: фильтр единичен и силен, количество валидных событий много меньше общего числа событий; это персональное событие и фильтр обязателен.

`sa` (по умолчанию `false`) - игнорировать контекст.
В обработчик никогда не будет передан контекст, независимо от того имеется он или нет.

`_local` (по умолчанию `false`) - указание что обработчик является локальным.
- Флаг является монопольным для события (обработчики с разным состоянием флага не допускаются).
- Локальные события не регистрируются в клиенте, вся обработка происходит исключительно внутри данного скрипта.
- Для обработчиков `SendEventLocal`, вызов которых извне не предусмотрен.

`frame` (по умолчанию `false`) - обработчик является обработчиком события кадра.
- Имя события игнорируется.
- Фильтр недопустим.
- Флаги `cfilter` и `_local` игнорируются.
- Обработчик ОБЯЗАН выполняться за 3 миллисекунды, никакого сложного кода.
- Параметры обработчика события кадра (`elapsedMs`, `timeMs`) НЕ совпадают с параметрами generic обработчика (`eventData`).

```lua
-- Использование флага клиентской фильтрации
local cFlags = { cfilter = true }
advEvent.RegisterEventHandler( false, OnFiltered, "SCRIPT_HEAVY_EVENT", { type = "rare" }, cFlags )

-- Использование флага локального события
local localFlags = { _local = true }
advEvent.RegisterEventHandler( false, OnLocal, "SCRIPT_LOCAL_ONLY", nil, localFlags )

-- Обработчик события кадра
local frameFlags = { frame = true }
advEvent.RegisterEventHandler( false, OnFrame, "IGNORED_NAME", nil, frameFlags )

-- Игнорирование контекста
advEvent.RegisterEventHandler( false, OnNoContext, "SCRIPT_MY_EVENT", nil, { sa = true } )
```

## Класс advReaction (Реакции)

### Методы advReaction

`advReaction.RegisterReactionHandler( self, handler, sysReaction, sourceWidget, flags )` - зарегистрировать обработчик реакции.

Параметры:
- `self`: `table` or `false` - контекст вызова обработчика
- `handler`: `function` - обработчик реакции
- `sysReaction`: `string` - непустое имя реакции
- `sourceWidget`: `TWidget` or `nil` - виджет-источник реакции
    - Если не задан, то источником считается контекст.
    - Если при этом контекст не является `TWidget` и не задан флаг `any` - будет ошибка.
- `flags`: `table (reactionFlags)` or `nil` - флаги конфигурации

Не возвращает значений.

`advReaction.UnRegisterReactionHandler( self, handler, sysReaction, sourceWidget, flags )` - дерегистрировать обработчик реакции.
Функция является обратной по отношению к `RegisterReactionHandler`, параметры идентичны.

`advReaction.RegisterReactionHandlers( self, reactionsTable )` - множественная версия регистрации.
- `reactionsTable`: `table (index from 1) of tables (reactionRegisterData)`

`advReaction.UnRegisterReactionHandlers( self, reactionsTable )` - множественная версия дерегистрации, параметры идентичны.

Поля записи `reactionRegisterData` соответствуют параметрам `RegisterReactionHandler`:

| Индекс | Параметр |
| --- | --- |
| `[1]` | `handler` |
| `[2]` | `sysReaction` |
| `[3]` | `sourceWidget` |
| `[4]` | `flags` |

```lua
-- При наличии виджета buttonWidget
-- Регистрация реакции на клик от конкретного виджета
local function OnButtonClick( reactionData )
    LogInfo( "Кнопка нажата" )
end
advReaction.RegisterReactionHandler( false, OnButtonClick, "OnClick", buttonWidget )

-- Множественная регистрация
local reactionsTable = {
    { OnButtonClick, "OnClick", buttonWidget, nil },
    { OnAnyClick, "OnClick", nil, { any = true } }
}
advReaction.RegisterReactionHandlers( false, reactionsTable )

-- Дерегистрация тем же составом параметров
advReaction.UnRegisterReactionHandlers( false, reactionsTable )
```

### Флаги advReaction

Флаги определяют специальные опции для конкретного обработчика. Представляются в виде таблицы `key-boolean`.

`sa` (по умолчанию `false`) - игнорировать контекст.
В обработчик никогда не будет передан контекст, независимо от того имеется он или нет.

`any` (по умолчанию `false`) - не фильтровать реакцию по источнику.
НЕ рекомендуется к использованию.

`raw` (по умолчанию `false`) - не оборачивать виджет реакции в `TWidget`.
- Флаг является монопольным для реакции (обработчики с разным состоянием флага не допускаются).
- Использовать ТОЛЬКО при крайней необходимости и при полном понимании для чего это нужно.

```lua
-- Реакция от любого источника
local anyFlags = { any = true }
advReaction.RegisterReactionHandler( false, OnGlobalClick, "OnClick", nil, anyFlags )

-- Игнорирование контекста
local saFlags = { sa = true }
advReaction.RegisterReactionHandler( false, OnClickNoCtx, "OnClick", buttonWidget, saFlags )
```

## Сводный перечень методов

### advEvent

| Метод | Контекст | Возврат | Назначение |
| --- | --- | --- | --- |
| `RegisterEventHandler( handler, sysEvent, [filter], [flags] )` | используется | - | Регистрация обработчика события |
| `UnRegisterEventHandler( handler, sysEvent, [filter], [flags] )` | используется | - | Дерегистрация обработчика события |
| `RegisterEventHandlers( eventsTable )` | используется | - | Множественная регистрация событий |
| `UnRegisterEventHandlers( eventsTable )` | используется | - | Множественная дерегистрация событий |
| `SendEvent( sysEvent, [eventData] )` | игнорируется | - | Глобальное событие, асинхронно |
| `SendEventUserMods( sysEvent, [eventData] )` | игнорируется | - | Глобальное событие пользовательским аддонам |
| `SendEventLocal( sysEvent, [eventData] )` | игнорируется | - | Локальное событие, синхронно |
| `TriggerFrameHandler( handler )` | используется, флагов нет | - | Однократный вызов в конце текущего кадра |
| `DeferredCall( handler, delayMs, ... )` | используется, флагов нет | `callId` | Отложенный вызов обработчика |
| `CancelDeferredCall( callId )` | игнорируется | - | Отмена отложенного вызова |

### advReaction

| Метод | Контекст | Возврат | Назначение |
| --- | --- | --- | --- |
| `RegisterReactionHandler( handler, sysReaction, sourceWidget, flags )` | используется | - | Регистрация обработчика реакции |
| `UnRegisterReactionHandler( handler, sysReaction, sourceWidget, flags )` | используется | - | Дерегистрация обработчика реакции |
| `RegisterReactionHandlers( reactionsTable )` | используется | - | Множественная регистрация реакций |
| `UnRegisterReactionHandlers( reactionsTable )` | используется | - | Множественная дерегистрация реакций |

### Методы, доступные через WidgetCore

Оба класса зарегистрированы вызовом `RegisterWidgetcoreExternalLib`, поэтому все 14 методов доступны любому `TWidget` наравне с нативными методами виджета.

Контекст при вызове через `:` на виджете передается автоматически, отдельная передача `self` не требуется.

```lua
-- Вызов методов библиотеки прямо на виджете
mainForm.wtButton:RegisterReactionHandler( OnButtonClick, "OnClick" )
mainForm.wtButton:RegisterEventHandler( OnSomeEvent, "SCRIPT_MY_EVENT" )

-- Источник реакции не задан, берется сам виджет-контекст
-- Дерегистрация той же записью
mainForm.wtButton:UnRegisterReactionHandler( OnButtonClick, "OnClick" )
```

::: warning {no-title}
`RegisterWidgetcoreExternalLib` копирует методы библиотеки в WidgetCore.
Конфликт имен с уже существующими методами запрещен, равно как и регистрация не-функций.
:::

## О контексте (self)

Для корректной работы методов классов необходим контекст `self`.
`advEvent` и `advReaction` поддерживают корректную передачу контекста в обработчики, соответственно делать методы классов обработчиками - можно.

### Правила передачи контекста

Все методы для (де)регистрации событий / реакций поддерживают флаги, для них передача контекста работает следующим образом:
- Если выполняется вызов метода (через `:`) из наследников `advEvent` / `advReaction` или связанный с `TWidget`, контекст передается автоматически.
- Если контекст мешает, требуется явный запрет через флаг `sa`.
- Если нужно выполнить вызов в ином месте, следует использовать форму `libName.MethodName( context, ... )`.
- Если контекст не нужен, вместо него надлежит передать `false` (не `nil`).

Следующие методы используют контекст, но не поддерживают флаги:
- `advEvent:TriggerFrameHandler`
- `advEvent:DeferredCall`

Для них правила те же, кроме запрета через `sa`: при ненужном контексте передается `false`.

На следующие методы контекст никак не влияет (может быть произвольным, в том числе сама библиотека):
- `advEvent:SendEvent`
- `advEvent:SendEventUserMods`
- `advEvent:SendEventLocal`
- `advEvent:CancelDeferredCall`

Для этих методов рекомендуется всегда использовать форму `advEvent:MethodName( ... )` или `self:MethodName( ... )` в наследниках.

### Запрещенные формы вызова

::: danger {no-title}
Форма `libName:MethodName( ... )` для методов, использующих контекст, ЗАПРЕЩЕНА.
Такой вызов приведет к тому, что контекстом будет сама библиотека `advEvent` / `advReaction`, возможна ее порча.
:::

```lua
-- Верно: контекст передан явно, отсутствие контекста обозначено через false
advEvent.RegisterEventHandler( false, OnMyEvent, "SCRIPT_MY_EVENT" )
advReaction.RegisterReactionHandler( false, OnClick, "OnClick", buttonWidget )

-- Верно: контекст объект, вызов из метода наследника или TWidget
self:RegisterEventHandler( self.OnMyEvent, "SCRIPT_MY_EVENT" )

-- Неверно: контекстом станет сама библиотека
advEvent:RegisterEventHandler( OnMyEvent, "SCRIPT_MY_EVENT" )

-- Неверно: nil вместо false, отсутствие контекста так не обозначается
advEvent.RegisterEventHandler( nil, OnMyEvent, "SCRIPT_MY_EVENT" )
```

### Исполнение обработчиков

```lua
-- Исполнение generic обработчика при наличии контекста
handler( handlerContext, eventData )

-- Исполнение generic обработчика при отсутствии контекста
handler( eventData )

-- Исполнение обработчика события кадра при наличии контекста
frameHandler( handlerContext, elapsedMs, timeMs )

-- Исполнение обработчика события кадра при отсутствии контекста
frameHandler( elapsedMs, timeMs )
```

## Совместимость с нативным API

Библиотека подменяет часть нативных функций, прямой доступ к ним сохранен под именами с суффиксом `Raw`.

| Нативная функция | Куда перенаправлена |
| --- | --- |
| `common.RegisterEventHandler( handler, sysEvent, filter )` | `advEvent.RegisterEventHandler( false, handler, sysEvent, filter, filter and { cfilter = true } )` |
| `common.UnRegisterEventHandler( handler, sysEvent, filter )` | `advEvent.UnRegisterEventHandler( false, handler, sysEvent, filter, filter and { cfilter = true } )` |
| `common.RegisterReactionHandler( handler, sysReaction )` | `advReaction.RegisterReactionHandler( false, handler, sysReaction, nil, { any = true } )` |
| `common.UnRegisterReactionHandler( handler, sysReaction )` | `advReaction.UnRegisterReactionHandler( false, handler, sysReaction, nil, { any = true } )` |

Сохраненные оригиналы: `common.RegisterEventHandlerRaw`, `common.UnRegisterEventHandlerRaw`, `common.RegisterReactionHandlerRaw`, `common.UnRegisterReactionHandlerRaw`.

Удалены (выставлены в `false`): `common.UnRegisterEvent`, `common.UnRegisterReaction`.

::: warning {no-title}
Обертки работают без контекста (`false`), с клиентской фильтрацией при наличии фильтра и с реакцией от любого источника.
Смешивание оберток и прямых вызовов `advEvent` / `advReaction` для одного и того же обработчика недопустимо: параметры регистрации не совпадут.
:::

## Отладочный API

Отладочные глобальные функции доступны только при запуске с исходного кода.

`LogRegisteredEvents()` - вывести в лог подробную информацию по всем зарегистрированным событиям.

`LogRegisteredReactions()` - вывести в лог подробную информацию по всем зарегистрированным реакциям.

`LogDeferredFunctions()` - вывести в лог информацию по отложенным вызовам функций.

`ListenToEvent( ... )` - выводить в лог содержимое приходящих событий, параметры - имена событий.

`StopListenToEvent( ... )` - прекратить вывод в лог содержимого приходящих событий, параметры - имена событий.

`ListenToReaction( ... )` - выводить в лог содержимое приходящих реакций, параметры - имена реакций.

`StopListenToReaction( ... )` - прекратить вывод в лог содержимого приходящих реакций, параметры - имена реакций.

```lua
-- Пример использования отладочного API
ListenToEvent( "SCRIPT_MY_EVENT", "SCRIPT_COMBAT_EVENT" )
ListenToReaction( "OnClick" )

-- Спустя некоторое время, для остановки трассировки
StopListenToEvent( "SCRIPT_MY_EVENT" )
StopListenToReaction( "OnClick" )

-- Вывод текущих зарегистрированных сущностей в лог
LogRegisteredEvents()
LogRegisteredReactions()
LogDeferredFunctions()
```