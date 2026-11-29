---
outline: deep
---


# Lua API Release

Список изменений в игровом API.


:::: success <Badge type="success" text="Release" /> <Badge type="success" text="29.11" />

::: details Новые / Изменённые страницы {open}

---

Функции:

- [auction.Open](/api/category/auction/function.auction.Open.md)
- [avatar.GetRegaliaList](/api/category/avatar/function.avatar.GetRegaliaList.md)
- [avatar.GetWarriorCombatAdvantage](/api/category/avatar/function.avatar.GetWarriorCombatAdvantage.md) - del
- [avatar.SetRegalia](/api/category/avatar/function.avatar.SetRegalia.md)
- [common.GetFirstPaymentBonusInfo](/api/category/common/function.common.GetFirstPaymentBonusInfo.md) - del
- [common.GetIntIdFromResource](/api/category/common/function.common.GetIntIdFromResource.md)
- [common.GetResourceFromIntId](/api/category/common/function.common.GetResourceFromIntId.md)
- [common.GetStateRelatedResourceGroup](/api/category/common/function.common.GetStateRelatedResourceGroup.md)
- [guild.GetAvatarHistory](/api/category/guild/function.guild.GetAvatarHistory.md) - del
- [guild.GetAbilities](/api/category/guild/function.guild.GetAbilities.md)
- [guild.GetHistory](/api/category/guild/function.guild.GetHistory.md) - del
- [guild.GetHistoryInfo](/api/category/guild/function.guild.GetHistoryInfo.md)
- [guild.GetItemsHistory](/api/category/guild/function.guild.GetItemsHistory.md) - del
- [guild.GetItemsOperationHistory](/api/category/guild/function.guild.GetItemsOperationHistory.md) - del
- [guild.GetLifestyle](/api/category/guild/function.guild.GetLifestyle.md)
- [guild.GetSelfOperationHistory](/api/category/guild/function.guild.GetSelfOperationHistory.md)
- [guild.GetSpells](/api/category/guild/function.guild.GetSpells.md)
- [guild.GetStorageActiveTab](/api/category/guild/function.guild.GetStorageActiveTab.md)
- [guild.GetStorageTabsInfo](/api/category/guild/function.guild.GetStorageTabsInfo.md)
- [guild.GetTitles](/api/category/guild/function.guild.GetTitles.md)
- [guild.HasRight](/api/category/guild/function.guild.HasRight.md)
- [guild.HasStorage](/api/category/guild/function.guild.HasStorage.md)
- [guild.RequestOperationHistory](/api/category/guild/function.guild.RequestOperationHistory.md)
- [guild.RequestSelfOperationHistory](/api/category/guild/function.guild.RequestSelfOperationHistory.md)
- [guild.SetStorageActiveTab](/api/category/guild/function.guild.SetStorageActiveTab.md)
- [guild.SetStorageTabParams](/api/category/guild/function.guild.SetStorageTabParams.md)
- [itemLib.GetCategorySysName](/api/category/itemLib/function.itemLib.GetCategorySysName.md)
- [itemLib.GetDescription](/api/category/itemLib/function.itemLib.GetDescription.md)
- [itemLib.GetIcon](/api/category/itemLib/function.itemLib.GetIcon.md)
- [itemLib.GetRequiredLevel](/api/category/itemLib/function.itemLib.GetRequiredLevel.md)
- [itemLib.GetSlotFullInfo](/api/category/itemLib/function.itemLib.GetSlotFullInfo.md)
- [itemLib.GetSysName](/api/category/itemLib/function.itemLib.GetSysName.md)
- [itemLib.IsGuildItem](/api/category/itemLib/function.itemLib.IsGuildItem.md)
- [itemLib.IsNeedCheckPredicates](/api/category/itemLib/function.itemLib.IsNeedCheckPredicates.md)
- [itemLib.IsRitual](/api/category/itemLib/function.itemLib.IsRitual.md)
- [itemLib.IsShowOnlyIconInLink](/api/category/itemLib/function.itemLib.IsShowOnlyIconInLink.md)
- [object.IsInteractable](/api/category/object/function.object.IsInteractable.md)
- [object.IsPet](/api/category/object/function.object.IsPet.md)
- [object.StartCheckDiminishing](/api/category/object/deprecated.function.object.StartCheckDiminishing.md) - deprecated
- [unit.GetPlayerRegalia](/api/category/unit/function.unit.GetPlayerRegalia.md)
- [unit.GetPlayerTitle](/api/category/unit/function.unit.GetPlayerTitle.md) - del
- [unit.GetPlayerTitles](/api/category/unit/function.unit.GetPlayerTitles.md) - del
- [unit.IsPlayerSameShard](/api/category/unit/function.unit.IsPlayerSameShard.md)
- [unit.SetPlayerTitle](/api/category/unit/function.unit.SetPlayerTitle.md) - del

---

Методы:
- [ResourceId:GetIntId](/api/category/ResourceId/method.GetIntId.md)
- [Widget:Reposition](/api/category/widget/Widget/method.Reposition.md)

---

Перечисления:
- [ENUM_DamageSource](/api/enums/enums.ENUM_DamageSource.md)
- [ENUM_GuildFinderSortColumn](/api/enums/enums.ENUM_GuildFinderSortColumn.md)
- [ENUM_GuildFocus](/api/enums/enums.ENUM_GuildFocus.md)
- [ENUM_GuildHistoryType](/api/enums/enums.ENUM_GuildHistoryType.md)
- [ENUM_GuildPlayStyle](/api/enums/enums.ENUM_GuildPlayStyle.md)
- [ENUM_GuildRecruitmentMode](/api/enums/enums.ENUM_GuildRecruitmentMode.md)
- [ENUM_PLAYER_REGALIA](/api/enums/enums.ENUM_PLAYER_REGALIA.md)

---

События:
- [EVENT_AVATAR_WARRIOR_COMBAT_ADVANTAGE_CHANGED](/api/events/events.EVENT_AVATAR_.md#event-avatar-warrior-combat-advantage-changed) - del
- [EVENT_DEVICE_](/api/events/events.EVENT_DEVICE_.md)
    - `EVENT_DEVICE_DAMAGE_RECEIVED`
    - `EVENT_DEVICE_DAMAGE_RECEIVED_UPDATE`
    - `EVENT_DEVICE_HEAL_RECEIVED`
    - `EVENT_DEVICE_HEAL_RECEIVED_UPDATE`
- [EVENT_GUILD_](/api/events/events.EVENT_GUILD_.md)
    - `EVENT_GUILD_AVATAR_HISTORY` - del
    - `EVENT_GUILD_OPERATION_HISTORY_READY`
    - `EVENT_GUILD_SELF_OPERATION_HISTORY_READY`
- [EVENT_HEALING_RECEIVED](/api/events/events.EVENT_HEALING_.md) - del
- [EVENT_PLAYER_](/api/events/events.EVENT_PLAYER_.md)
    - `EVENT_PLAYER_REGALIA_LIST_CHANGED`
    - `EVENT_PLAYER_REGALIA_CHANGED`
    - `EVENT_PLAYER_TITLE_CHANGED` - del
    - `EVENT_PLAYER_TITLES_CHANGED` - del
- [EVENT_UNIT_](/api/events/events.EVENT_UNIT_.md)
    - `EVENT_UNIT_DAMAGE_RECEIVED`
    - `EVENT_UNIT_DAMAGE_RECEIVED_UPDATE`
    - `EVENT_UNIT_HEAL_RECEIVED`
    - `EVENT_UNIT_HEAL_RECEIVED_UPDATE`

---

Типы:
- [AuctionId](/api/types/AuctionId.md)
- [BannerId](/api/types/BannerId.md)
- [GuildFlagId](/api/types/GuildFlagId.md)
- [GuildRankId](/api/types/GuildRankId.md)
- [NavigationLinkId](/api/types/NavigationLinkId.md)
- [PortraitId](/api/types/PortraitId.md)
- [TitleId](/api/types/TitleId.md)


:::

::::

## 18.0.0

<!--@include: @/changelog/18.0.0.md#basic-usage-->