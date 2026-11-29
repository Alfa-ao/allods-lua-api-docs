## EVENT_PLAYER_ASTRAL_UNLOCK_CHANGED

### Описание

```
EVENT_PLAYER_ASTRAL_UNLOCK_CHANGED
```

Событие присылается при изменении уровня астральной разблокировки игрока.

### Список параметров

- **`playerId`** `(ObjectId)` - идентификатор игрока.

---

## EVENT_PLAYER_GEAR_SCORE_CHANGED

### Описание

```
EVENT_PLAYER_GEAR_SCORE_CHANGED
```

Приходит, если изменился текущий рейтинг экипировки персонажа. Приходит только для главного и инспектируемого игроков.

### Список параметров

- **`playerId`** `(ObjectId)` - идентификатор игрока.

---

## EVENT_PLAYER_GREAT_CHANGED

### Описание

```
EVENT_PLAYER_GREAT_CHANGED
```

Приходит, если изменилось состояние величия игрока.

### Список параметров

- **`playerId`** `(ObjectId)` - идентификатор игрока.

---

## EVENT_PLAYER_REGALIA_LIST_CHANGED

<Badge type="success" text="18.0.0" />

### Описание

```
EVENT_PLAYER_REGALIA_LIST_CHANGED
```

Событие присылается при изменении списка доступных регалий основного игрока.

### Список параметров

- **`type`** `(number (enum ENUM_PLAYER_REGALIA_*))` - тип элемента изменившегося списка.

### Смотрите также

- [avatar.GetRegaliaList](/api/category/avatar/function.avatar.GetRegaliaList.md)
- [ENUM_PLAYER_REGALIA](/api/enums/enums.ENUM_PLAYER_REGALIA.md)

---

## EVENT_PLAYER_REGALIA_CHANGED

<Badge type="success" text="18.0.0" />

### Описание

```
EVENT_PLAYER_REGALIA_CHANGED
```

Событие присылается при изменении выбранного особого визуального элемента любого игрока находящегося в области видимости (включая себя).

### Список параметров

- **`playerId`** `(ObjectId (not nil))` - идентификатор игрока.
- **`type`** `(number (enum ENUM_PLAYER_REGALIA_*))` - тип изменившейся регалии.

### Смотрите также

- [unit.GetPlayerRegalia](/api/category/unit/function.unit.GetPlayerRegalia.md)
- [ENUM_PLAYER_REGALIA](/api/enums/enums.ENUM_PLAYER_REGALIA.md)

---

## EVENT_PLAYER_TITLE_CHANGED

### Описание

::: danger Удалено

<Badge type="danger" text="18.0.0" />

```
EVENT_PLAYER_TITLE_CHANGED
```
:::

Событие присылается при изменении титула основного игрока или любого игрока, находящегося в области видимости.

### Список параметров

- **`id`** `(ObjectId)` - идентификатор юнита.

### Смотрите также

- [unit.GetPlayerTitle](/api/category/unit/function.unit.GetPlayerTitle.md)

---

## EVENT_PLAYER_TITLES_CHANGED

### Описание

::: danger Удалено

<Badge type="danger" text="18.0.0" />

```
EVENT_PLAYER_TITLES_CHANGED
```
:::

Событие присылается при изменении списка доступных титулов персонажа, находящегося в области видимости.

### Список параметров

- **`id`** `(ObjectId)` - идентификатор персонажа.

### Смотрите также

- [unit.GetPlayerTitle](/api/category/unit/function.unit.GetPlayerTitle.md)