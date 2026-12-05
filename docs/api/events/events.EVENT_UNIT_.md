## EVENT_UNIT_CLASS_CHANGED

### Описание

```
EVENT_UNIT_CLASS_CHANGED
```

Событие присылается при изменении информации о классе юнита.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_DAMAGE_RECEIVED

[<Badge type="warning" text="18.0.0" />](/changelog/18.0.0.md#18.0.0-EVENT_(DAMAGE.DEVICE.UNIT))

### Описание

```
EVENT_UNIT_DAMAGE_RECEIVED
```

Событие присылается при нанесении урона юниту. 

Для срабатывания данного события требуется срабатывание персонального фильтра по источнику, получателю или их владельцам. Смотри `common.RegisterEventHandler` и `common.EnablePersonalEvent`

::: warning Замечание
- Если урона нет, то может быть несколько факторов, повлиявших на это (вовсе не обязательно, что такой фактор только один).
- Если урона нет и ни один из факторов не сработал, то можно считать, что урон был полностью поглощен (full absorb).
:::

Для данного события существует событие обновления информации о источнике и цели, подробности смотри в `EVENT_UNIT_DAMAGE_RECEIVED_UPDATE`

### Список параметров

- **`amount`** `(number)` - общее значение урона.
- **`ability`** `(WString)` - Имя спелла или умения.
- **`sysSubElement`** `(string(ENUM_SubElement_...))` - Тип урона.
- **`damageSource`** `(number(ENUM_DamageSource_*))` - тип источника урона.
- **`sourceTags`** `(table of CombatTagId|nil)` - Список (индексирован с `1`) усиливающих и ослабляющих эффектов на том, кто наносит урон.
- **`targetTags`** `(table of CombatTagId|nil)` - Список (индексирован с `1`) усиливающих и ослабляющих эффектов на том, кто получает урон.

- В зависимости от того, чем был нанесен урон, одно из следующих полей будет не `nil`:

    - **`spellId`** `(SpellId(ResourceId))` - Id спелла.
    - **`abilityId`** `(AbilityId(ResourceId))` - Id абилки.
    - **`buffId`** `(BuffId(ResourceId))` - Id буффа.
    - **`mapModifierId`** `(MapModifierId(ResourceId))` - Id модификатора карты.
    - **`isFall`** `(boolean)` - Урон от падения.
    - **`isExploit`** `(boolean)` - Урон от эксплойта.
    - **`isAstralHit`** `(boolean)` - Урон от астрала.

- Следующие поля заполняются, если был факт срабатывания соответствующего модификатора:

    - **`isDodge`** `(boolean|nil)` - Увернулась ли цель от удара.
    - **`isMiss`** `(boolean|nil)` - Был ли промах.
    - **`isCritical`** `(boolean|nil)` - Был ли нанесён Critical Damage (увеличенный урон).
    - **`isGlancing`** `(boolean|nil)` - Был ли нанесён glancing damage (уменьшенный урон).
    - **`lethal`** `(boolean|nil)` - этот удар был финальным. Юнит умер.


- **`shieldBlock`** `(number(int))` - Величина заблокированного урона, если был Shield Block, иначе 0.
- **`parry`** `(number(int))` - Величина парированного урона, если был Parry, иначе 0.
- **`resist`** `(number(int))` - Величина зарезистенного урона, если был резист, иначе 0.
- **`barrier`** `(number(int))` - Величина урона, поглощенного барьером, если последний сработал, иначе 0.
- **`absorb`** `(number(int))` - Неотрицательная величина урона, поглощенного бафами.
- **`toMount`** `(number(int))` - Неотрицательная величина урона, поглощенного маунтом.
- **`multipliersAbsorb`** `(number(int))` - Величина, на которую уменьшился урон из-за множителей урона на цели (может быть отрицательной, если урон увеличился).
- **`runesAbsorb`** `(number(int))` - Неотрицательная величина урона, отраженного защитными рунами.
- **`overallAbsorbedDamage`** `(number(int))` - Величина всего поглощенного урона (урон ушёл в какую-то сущность).
- **`overallPreventedDamage`** `(number(int))` - Величина всего предотвращённого урона (урон вообще не попал в игрока).



В данный момент:

- `overallAbsorbedDamage` = `absorb` + `barrier` + `toMount`
- `overallPreventedDamage` = `multipliersAbsorb` + `runesAbsorb`.

### Примеры

::: details По аватару наносит урон - Королевский скорпион

```lua
table(1) {
    [1] => table(20) {
        ["ability"] => WString(5) "Атака"
        ["absorb"] => number(0)
        ["amount"] => number(0)
        ["barrier"] => number(0)
        ["damageSource"] => number(0)
        ["multipliersAbsorb"] => number(0)
        ["overallAbsorbedDamage"] => number(0)
        ["overallPreventedDamage"] => number(0)
        ["parry"] => number(0)
        ["resist"] => number(0)
        ["runesAbsorb"] => number(0)
        ["shieldBlock"] => number(0)
        ["sourceHasMaster"] => boolean(false)
        ["sourceId"] => number(56614)
        ["sourceName"] => WString(20) "Королевский скорпион"
        ["spellId"] => userdata(SpellId) = {
            spellLib.GetActionGroups = table(2) {
                [1] => userdata(ActionGroupId) = {
                    GetInfo = table(2) {
                        ["name"] => WString(20) "Автоматическая атака"
                        ["sysName"] => string(0) ""
                    }
                }
                [2] => userdata(ActionGroupId) = {
                    GetInfo = table(2) {
                        ["name"] => WString(18) "Атаки ближнего боя"
                        ["sysName"] => string(0) ""
                    }
                }
            }
        }
        ["sysSubElement"] => string(24) "ENUM_SubElement_PHYSICAL"
        ["targetId"] => number(1785) -- avatar.GetId()
        ["targetName"] => WString(10) "ТвойНикАватара"
        ["toMount"] => number(0)
    }
}
```
:::

::: details Аватар наносит урон по - Королевский скорпион

```lua
table(1) {
    [1] => table(21) {
        ["ability"] => WString(9) "Выжигание"
        ["absorb"] => number(0)
        ["amount"] => number(382198)
        ["barrier"] => number(0)
        ["damageSource"] => number(0)
        ["lethal"] => boolean(true)
        ["multipliersAbsorb"] => number(0)
        ["overallAbsorbedDamage"] => number(0)
        ["overallPreventedDamage"] => number(0)
        ["parry"] => number(0)
        ["resist"] => number(0)
        ["runesAbsorb"] => number(0)
        ["shieldBlock"] => number(0)
        ["sourceHasMaster"] => boolean(false)
        ["sourceId"] => number(1785) -- avatar.GetId()
        ["sourceName"] => WString(10) "ТвойНикАватара"
        ["spellId"] => userdata(SpellId) = {
            spellLib.GetActionGroups = table(5) {
                [1] => userdata(ActionGroupId) = {
                    GetInfo = table(2) {
                        ["name"] => WString(21) "Вербальные заклинания"
                        ["sysName"] => string(0) ""
                    }
                }
                [2] => userdata(ActionGroupId) = {
                    GetInfo = table(2) {
                        ["name"] => WString(27) "Способности игровых классов"
                        ["sysName"] => string(0) ""
                    }
                }
                [3] => userdata(ActionGroupId) = {
                    GetInfo = table(2) {
                        ["name"] => WString(5) "Магия"
                        ["sysName"] => string(6) "magics"
                    }
                }
                [4] => userdata(ActionGroupId) = {
                    GetInfo = table(2) {
                        ["name"] => WString(16) "Магическая атака"
                        ["sysName"] => string(12) "magicattacks"
                    }
                }
                [5] => userdata(ActionGroupId) = {
                    GetInfo = table(2) {
                        ["name"] => WString(31) "Триггерные атакующие заклинания"
                        ["sysName"] => string(0) ""
                    }
                }
            }
        }
        ["sysSubElement"] => string(22) "ENUM_SubElement_ASTRAL"
        ["targetId"] => number(56629)
        ["targetName"] => WString(20) "Королевский скорпион"
        ["toMount"] => number(0)
    }
}
```
:::

::: details "Ледяной элементаль" атакует помощника "Тыллаах-Тынграх Сварливый Коготь" аватара

```lua
table(1) {
    [1] => table(22) {
        ["ability"] => WString(15) "Ледяные осколки"
        ["absorb"] => number(0)
        ["amount"] => number(3479)
        ["barrier"] => number(0)
        ["buffId"] => userdata(BuffId) = {
            object.GetBuffInfo = table(14) {
                ["buffId"] => userdata(BuffId) = *RECURSION*
                ["canDetach"] => boolean(false)
                ["gainSpells"] => table(0) {
                }
                ["groups"] => table(1) {
                    ["magics"] => boolean(true)
                }
                ["isGradual"] => boolean(false)
                ["isNeedVisualize"] => boolean(true)
                ["isNeedVisualizeDuration"] => boolean(true)
                ["isPositive"] => boolean(false)
                ["isStackable"] => boolean(true)
                ["name"] => WString(15) "Ледяные осколки"
                ["priority"] => number(1)
                ["stackLimit"] => number(5)
                ["sysName"] => string(0) ""
                ["texture"] => userdata(UITextureId) = {}
            }
        }
        ["damageSource"] => number(1)
        ["multipliersAbsorb"] => number(0)
        ["overallAbsorbedDamage"] => number(0)
        ["overallPreventedDamage"] => number(0)
        ["parry"] => number(0)
        ["resist"] => number(0)
        ["runesAbsorb"] => number(0)
        ["shieldBlock"] => number(0)
        ["sourceHasMaster"] => boolean(false)
        ["sourceId"] => number(77623)
        ["sourceName"] => WString(18) "Ледяной элементаль"
        ["sysSubElement"] => string(20) "ENUM_SubElement_COLD"
        ["targetId"] => number(77627)
        ["targetMasterId"] => number(1785)
        ["targetMasterName"] => WString(10) "ТвойНикАватара"
        ["targetName"] => WString(32) "Тыллаах-Тынграх Сварливый Коготь"
        ["toMount"] => number(0)
    }
}
```
:::

::: details Помощник "Мрак" аватара атакует "Ледяной элементаль"

```lua
table(1) {
    [1] => table(22) {
        ["ability"] => WString(10) "Рассечение"
        ["absorb"] => number(0)
        ["amount"] => number(888)
        ["barrier"] => number(0)
        ["buffId"] => userdata(BuffId) = {
            object.GetBuffInfo = table(14) {
                ["buffId"] => userdata(BuffId) = *RECURSION*
                ["canDetach"] => boolean(false)
                ["gainSpells"] => table(0) {
                }
                ["groups"] => table(0) {
                }
                ["isGradual"] => boolean(false)
                ["isNeedVisualize"] => boolean(true)
                ["isNeedVisualizeDuration"] => boolean(true)
                ["isPositive"] => boolean(false)
                ["isStackable"] => boolean(true)
                ["name"] => WString(10) "Рассечение"
                ["priority"] => number(1)
                ["stackLimit"] => number(1)
                ["sysName"] => string(0) ""
                ["texture"] => userdata(UITextureId) = {}
            }
        }
        ["damageSource"] => number(1)
        ["multipliersAbsorb"] => number(0)
        ["overallAbsorbedDamage"] => number(0)
        ["overallPreventedDamage"] => number(0)
        ["parry"] => number(0)
        ["resist"] => number(0)
        ["runesAbsorb"] => number(0)
        ["shieldBlock"] => number(0)
        ["sourceHasMaster"] => boolean(true)
        ["sourceId"] => number(77628)
        ["sourceMasterId"] => number(1785)
        ["sourceMasterName"] => WString(10) "ТвойНикАватара"
        ["sourceName"] => WString(4) "Мрак"
        ["sysSubElement"] => string(24) "ENUM_SubElement_PHYSICAL"
        ["targetId"] => number(77623)
        ["targetName"] => WString(18) "Ледяной элементаль"
        ["toMount"] => number(0)
    }
}
```
:::

### Примеры

```lua
common.RegisterEventHandler( OnFunc, "EVENT_UNIT_DAMAGE_RECEIVED", {
    sourceId = petId, -- кто нанёс урон (источник)
    targetId = bossId, -- кто получил урон (цель)
} )
```

::: success UIAddon
Так можно, это будет работать. Но это жесткий фильтр, событие будет приходить для конкретной пары источник / таргет.

Для событий урона / отхила, вероятно, будет удобнее зарегистрировать обработчик без фильтров и включать / выключать фильтр руками. Используя `common.EnablePersonalEvent` и `common.DisablePersonalEvent`. Событие будет сформировано если хотя-бы одно из полей `sourceId` / `targetId` / `sourceMasterId` / `targetMasterId` совпадет с каким-нибудь `personalEventFilter`. Только учитывайте что он общий на все аддоны. И важно быть аккуратным и следить чтобы неактуальные id не повисли в списках навечно.

- [Post](https://discord.com/channels/481020470448226305/982615796926799902/1576172173566017566)
:::

### Смотрите также

- [CombatTagId](/api/types/CombatTagId.md)
- [ENUM_SubElement](/api/enums/enums.ENUM_SubElement.md)
- [ENUM_DamageSource](/api/enums/enums.ENUM_DamageSource.md)

---

## EVENT_UNIT_DAMAGE_RECEIVED_UPDATE

[<Badge type="success" text="18.0.0" />](/changelog/18.0.0.md#18.0.0-EVENT_(DAMAGE.DEVICE.UNIT))

### Описание

```
EVENT_UNIT_DAMAGE_RECEIVED_UPDATE
```

Событие присылается если появились новые данные об источнике или цели урона: стали доступны идентификаторы, имя, информация о владельцах и тп.

Событие наследует фильтр от основного события [EVENT_UNIT_DAMAGE_RECEIVED](/api/events/events.EVENT_UNIT_.md#event-unit-damage-received) к которому оно относится.

### Список параметров

В данном событии имеются общие поля описывающие источник и цель, список смотри в EVENT_*_(DAMAGE/HEAL)_RECEIVED(_UPDATE), иных полей событие не имеет. (HELP)

---

## EVENT_UNIT_DEAD_CHANGED

### Описание

```
EVENT_UNIT_DEAD_CHANGED
```

Событие присылается при изменении статуса смерти юнита (юнит умер или ожил).

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_EQUIPMENT_CHANGED

### Описание

```
EVENT_UNIT_EQUIPMENT_CHANGED
```

Событие присылается при изменении экипировки юнита (главный игрок или игрок, инспектируемый главным).

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

- **`slotType`** `(number(ITEM_CONT_...))` - Тип контейнера. Значения соответствуют перечислению `ITEM_CONT_...`.
(HELP)
---

## EVENT_UNIT_FACTION_CHANGED

### Описание

```
EVENT_UNIT_FACTION_CHANGED
```

Событие присылается при изменении фракции юнита.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_FAIRY_CHANGED

### Описание

```
EVENT_UNIT_FAIRY_CHANGED
```

Событие присылается при изменении покровителя.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор объекта.


---

## EVENT_UNIT_FAIRY_RANK_CHANGED

### Описание

```
EVENT_UNIT_FAIRY_RANK_CHANGED
```

Событие присылается при изменении ранга покровителя (номера или статуса временный/постоянный).

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор объекта, чей покровитель поменял ранг.

---

## EVENT_UNIT_FATALITY_CHANGED

### Описание

```
EVENT_UNIT_FATALITY_CHANGED
```

Событие приходит, если изменилось состояние проигрывания фаталити на каком-то юните.

### Список параметров

- **`id`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_FOLLOWERS_LIST_CHANGED

### Описание

```
EVENT_UNIT_FOLLOWERS_LIST_CHANGED
```

Событие присылается каждый раз, когда у какого-либо игрока меняется список подчиненных юнитов (петы, ассистенты, турели и т.п.).

### Список параметров

- **`id`** `(ObjectId)` - Идентификатор игрока, у которого изменился список подчиненных юнитов.

### Смотрите также

- [unit.GetFollowers](/api/category/unit/function.unit.GetFollowers.md)

---

## EVENT_UNIT_GUILD_CHANGED

### Описание

```
EVENT_UNIT_GUILD_CHANGED
```

Событие присылается в случае изменения гильдии какого-либо игрока.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор игрока.

---

## EVENT_UNIT_HEAL_RECEIVED

[<Badge type="success" text="18.0.0" />](/changelog/18.0.0.md#18.0.0-EVENT_(DAMAGE.DEVICE.UNIT))

### Описание

```
EVENT_UNIT_HEAL_RECEIVED
```

Событие присылается при получении исцеления юнитом.

Для срабатывания данного события требуется срабатывание персонального фильтра по источнику, получателю или их владельцам. Смотри `common.RegisterEventHandler` и `common.EnablePersonalEvent`.

Для данного события существует событие обновления информации о источнике и цели, подробности смотри в `EVENT_UNIT_HEAL_RECEIVED_UPDATE`

### Список параметров

В данном событии имеются общие поля описывающие источник и цель, список смотри в EVENT_*_(DAMAGE/HEAL)_RECEIVED(_UPDATE) (HELP)

- **`heal`** `(number(int))` - на сколько единиц юнит был вылечен
- **`healthLevel`** `(number(int))` - уровень лечения
- **`isCritical`** `(boolean)` - был ли крит при лечении
- **`isGlancing`** `(boolean)` - было ли лечение ослабленным
- **`isLifeSteal`** `(boolean)` - это лечение от характеристики "Кровожадность"
- **`resisted`** `(number(int))` - величина лечения, которая поглощена из-за сложности ран
- **`runeResisted`** `(number(int))` - величина лечения, которая поглощена рунической сложностью ран
- **`absorbed`** `(number(int))` - величина лечения, которая поглощена другими причинами (например, дебуффами).
- **`overload`** `(number(int))` - величина избыточного лечения, которую не получила цель, т.к. упёрлась в лимит здоровья
- **`lethality`** `(number(float))` - величина сложности ран цели в момент лечения

В зависимости от того чем был похилен юнит (одно из трех):
- **`spellId`** `(SpellId|nil)` - Id спелла, которым лечили, если лечили спеллом.
- **`abilityId`** `(AbilityId|nil)` - Id абилки, которой лечили, если лечили абилкой.
- **`buffId`** `(BuffId|nil)` - Id буффа, которым лечили, если лечили буффом.

- **`isFall`** `(boolean)` - `true`, если здоровье изменено из-за падения

---

## EVENT_UNIT_HEAL_RECEIVED_UPDATE

[<Badge type="success" text="18.0.0" />](/changelog/18.0.0.md#18.0.0-EVENT_(DAMAGE.DEVICE.UNIT))

### Описание

```
EVENT_UNIT_HEAL_RECEIVED_UPDATE
```

Событие присылается если появились новые данные об источнике или цели исцеления: стали доступны идентификаторы, имя, информация о владельцах и тп.

Событие наследует фильтр от основного события `EVENT_UNIT_HEAL_RECEIVED` к которому оно относится.

### Список параметров

В данном событии имеются общие поля описывающие источник и цель, список смотри в EVENT_*_(DAMAGE/HEAL)_RECEIVED(_UPDATE), иных полей событие не имеет. (HELP)

---

## EVENT_UNIT_HONOR_VALUE_CHANGED

### Описание

```
EVENT_UNIT_HONOR_VALUE_CHANGED
```

Событие присылается каждый раз, когда у игрока меняется слава.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор игрока.

---

## EVENT_UNIT_LEVEL_CHANGED

### Описание

```
EVENT_UNIT_LEVEL_CHANGED
```

Событие присылается при изменении уровня.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.
- **`amount`** `(number)` - Изменение уровня.

---

## EVENT_UNIT_MANA_CHANGED

### Описание

::: danger VERSION: [<Badge type="warning" text="17.0.01.43" />](/changelog/17.0.0.md#17.0.0-UNIT_MANA)

Событие удалено.

```
EVENT_UNIT_MANA_CHANGED
```
:::

Событие присылается при изменении процентного значения маны юнита и числового значения для аватара.

::: warning Замечание
Событие приходит только если аватар находится в группе или рейде с ГГ.
:::

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_MANA_PERCENTAGE_CHANGED

### Описание

::: danger VERSION: [<Badge type="warning" text="17.0.01.43" />](/changelog/17.0.0.md#17.0.0-UNIT_MANA)

Событие удалено.

```
EVENT_UNIT_MANA_PERCENTAGE_CHANGED
```
:::

Событие присылается при изменении маны юнита.

::: warning Замечание
Для срабатывания данного события требуется указание идентификатора объекта в качестве параметра функции `common.RegisterEventHandler`.
:::

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_MESSAGE

### Описание

```
EVENT_UNIT_MESSAGE
```

Событие присылается, если NPC или моб прислал текстовое сообщение.

### Список параметров

- **`id`** `(ObjectId|nil)` - Id юнита, если есть, иначе nil.
- **`name`** `(WString)` - Имя юнита.
- **`message`** `(WString)` - Текстовое сообщение от NPC.
- **`isWhisper`** `(boolean)` - Является ли сообщение личным.

---

## EVENT_UNIT_MOOD_CHANGED

### Описание

```
EVENT_UNIT_MOOD_CHANGED
```

Событие приходит, если у какого-либо игрока изменилось настроение.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор игрока.

---

## EVENT_UNIT_MOUNT_HEALTH_CHANGED

### Описание

```
EVENT_UNIT_MOUNT_HEALTH_CHANGED
```

Событие присылается каждый раз, когда у игрока меняется текущее здоровье ездового животного.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор игрока.
- **`health`** `(number)` - Точная величина здоровья маунта, если такая информация доступна (иначе 0).

---

## EVENT_UNIT_POS_CHANGED

### Описание

```
EVENT_UNIT_POS_CHANGED
```

Событие присылается при изменении координат юнита. В данный момент такое событие приходит только для юнитов, задетекченных специальным умением главного игрока.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_PVP_FLAG_CHANGED

### Описание

```
EVENT_UNIT_PVP_FLAG_CHANGED
```

Событие присылается при изменении PvP-флага какого-либо юнита (игрока или моба). У моба может поменяться только unit.GetPvPFlagInfo(id).isOn.(HELP)

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_RAGE_CHANGED

### Описание

```
EVENT_UNIT_RAGE_CHANGED
```

Событие приходит, если изменилось количество Гнева у юнита.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

### Смотрите также

- [unit.GetRage](/api/category/unit/function.unit.GetRage.md)

---

## EVENT_UNIT_RELATION_CHANGED

### Описание

```
EVENT_UNIT_RELATION_CHANGED
```

Событие присылается при возможном изменении состояния юнита (враждебное/дружественное/нейтральное). Присылается одновременно с событиями `EVENT_UNIT_FACTION_CHANGED` (при смене фракции юнита), `EVENT_UNIT_PVP_FLAG_CHANGED` (при смене PvP-флага) и `EVENT_GROUP_CHANGED` (при изменении состава группы).

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

---

## EVENT_UNIT_TAG_CHANGED

### Описание

```
EVENT_UNIT_TAG_CHANGED
```

Событие присылается при изменении потаганности моба. Моб становится потаганным, когда какой-нибудь игрок вступает с ним в бой. После этого, в случае скоропостижной смерти моба, весь лут достается этому игроку вне зависимости от того, кто еще участвовал в жестоком убийстве.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор моба.

### Смотрите также

- [unit.IsTagged](/api/category/unit/function.unit.IsTagged.md)
- [unit.IsTaggedByMainPlayer](/api/category/unit/function.unit.IsTaggedByMainPlayer.md)

---

## EVENT_UNIT_TOOK_MONEY

### Описание

```
EVENT_UNIT_TOOK_MONEY
```

Событие присылается, если игрок в группе (или аватар) взял лут (деньги).

### Список параметров

- **`ownerId`** `(ObjectId)` - Идентификатор игрока, взявшего предмет.
- **`mobId`** `(ObjectId|nil)` - Идентификатор моба, с которого были взяты деньги (nil, если моб далеко).
- **`money`** `(number)` - Количество взятых денег.

---

## EVENT_UNIT_VETERAN_RANK_CHANGED

### Описание

```
EVENT_UNIT_VETERAN_RANK_CHANGED
```

Событие приходит, если изменился ветеранский ранг игрока.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор игрока.

---

## EVENT_UNIT_WILL_CHANGED

### Описание

```
EVENT_UNIT_WILL_CHANGED
```

Событие приходит, если изменилось количество Воли у юнита.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

### Смотрите также

- [unit.GetWill](/api/category/unit/function.unit.GetWill.md)

---

## EVENT_UNIT_ZONE_PVP_TYPE_CHANGED

### Описание

```
EVENT_UNIT_ZONE_PVP_TYPE_CHANGED
```

Событие присылается при изменении PvP-типа зоны для игрока.

### Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор игрока.

---