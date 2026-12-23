---
outline: deep
---

# Lua API Release

Список изменений в игровом API.

:::: success <Badge type="success" text="Release" />

::: details Справочник [24.12]

- [UIAddon](/guides/ResourceSystem/UIAddon.md) - Все доступные ресурсы `ResourceSystem`.
- [avatar.GetContextActions](/api/category/avatar/function.avatar.GetContextActions.md) - Недостающая функция. <Badge type="success" text="Добавлено [24.12]" />
- [WString](/api/types/WString.md) - Дополнительное объяснение. <Badge type="warning" text="Изменено [24.12]" />

:::

::: details Новые / Изменённые страницы [12.12] {open}

---

CoreScripts:

- [AdvancedHandlersUserMods](/guides/CoreScripts/AdvancedHandlersUserMods.md) - <Badge type="success" text="Добавлено" />
- [ClassesImplementation](/guides/CoreScripts/ClassesImplementation.md) - <Badge type="success" text="Добавлено" />
- [WidgetBaseClasses](/guides/CoreScripts/WidgetBaseClasses.md) - <Badge type="success" text="Добавлено" />
- [WidgetCoreUserMods](/guides/CoreScripts/WidgetCoreUserMods.md) - <Badge type="success" text="Добавлено" />

Функции:

- [auction.Open](/api/category/auction/function.auction.Open.md) - <Badge type="success" text="Добавлено" />
- [auction.Close](/api/category/auction/function.auction.Close.md) - <Badge type="success" text="Добавлено [12.12]" />
- [auction.GetCurrentState](/api/category/auction/function.auction.GetCurrentState.md) - <Badge type="success" text="Добавлено [12.12]" />
- [avatar.GetCurrencies](/api/category/avatar/function.avatar.GetCurrencies.md)
- [avatar.GetRegaliaList](/api/category/avatar/function.avatar.GetRegaliaList.md) - <Badge type="success" text="Добавлено" />
- [avatar.GetWarriorCombatAdvantage](/api/category/avatar/function.avatar.GetWarriorCombatAdvantage.md) - <Badge type="info" text="Удалено" />
- [avatar.SetRegalia](/api/category/avatar/function.avatar.SetRegalia.md) - <Badge type="success" text="Добавлено" />
- [common.CallTooltip](/api/category/common/function.common.CallTooltip.md)
- [common.EnablePersonalEvent](/api/category/common/function.common.EnablePersonalEvent.md)
- [common.GetFirstPaymentBonusInfo](/api/category/common/function.common.GetFirstPaymentBonusInfo.md) - <Badge type="info" text="Удалено" />
- [common.GetIntIdFromResource](/api/category/common/function.common.GetIntIdFromResource.md) - <Badge type="success" text="Добавлено" />
- [common.GetResourceFromIntId](/api/category/common/function.common.GetResourceFromIntId.md) - <Badge type="success" text="Добавлено" />
- [common.GetStateManagedAddons](/api/category/common/function.common.GetStateManagedAddons.md)
- [common.GetStateRelatedResourceGroup](/api/category/common/function.common.GetStateRelatedResourceGroup.md) - <Badge type="success" text="Добавлено" />
- [common.GetTerritoryInfo](/api/category/common/function.common.GetTerritoryInfo.md)
- [guild.GetAbilities](/api/category/guild/function.guild.GetAbilities.md) - <Badge type="success" text="Добавлено" />
- [guild.GetAvatarHistory](/api/category/guild/function.guild.GetAvatarHistory.md) - <Badge type="info" text="Удалено" />
- [guild.GetBankInfo](/api/category/guild/function.guild.GetBankInfo.md)
- [guild.GetCurrencies](/api/category/guild/function.guild.GetCurrencies.md)
- [guild.GetHistory](/api/category/guild/function.guild.GetHistory.md) - <Badge type="info" text="Удалено" />
- [guild.GetHistoryInfo](/api/category/guild/function.guild.GetHistoryInfo.md) - <Badge type="success" text="Добавлено" />
- [guild.GetItemsHistory](/api/category/guild/function.guild.GetItemsHistory.md) - <Badge type="info" text="Удалено" />
- [guild.GetItemsOperationHistory](/api/category/guild/function.guild.GetItemsOperationHistory.md) - <Badge type="info" text="Удалено" />
- [guild.GetLifestyle](/api/category/guild/function.guild.GetLifestyle.md) - <Badge type="success" text="Добавлено" />
- [guild.GetLimits](/api/category/guild/function.guild.GetLimits.md)
- [guild.GetMemberBalance](/api/category/guild/function.guild.GetMemberBalance.md)
- [guild.GetMembers](/api/category/guild/function.guild.GetMembers.md)
- [guild.GetMounts](/api/category/guild/function.guild.GetMounts.md)
- [guild.GetOperationHistory](/api/category/guild/function.guild.GetOperationHistory.md)
- [guild.GetRank](/api/category/guild/function.guild.GetRank.md)
- [guild.GetRankInfo](/api/category/guild/function.guild.GetRankInfo.md)
- [guild.GetRights](/api/category/guild/function.guild.GetRights.md)
- [guild.GetSelfOperationHistory](/api/category/guild/function.guild.GetSelfOperationHistory.md) - <Badge type="success" text="Добавлено" />
- [guild.GetSpells](/api/category/guild/function.guild.GetSpells.md) - <Badge type="success" text="Добавлено" />
- [guild.GetStorageActiveTab](/api/category/guild/function.guild.GetStorageActiveTab.md) - <Badge type="success" text="Добавлено" />
- [guild.GetStorageTabsInfo](/api/category/guild/function.guild.GetStorageTabsInfo.md) - <Badge type="success" text="Добавлено" />
- [guild.GetTitles](/api/category/guild/function.guild.GetTitles.md) - <Badge type="success" text="Добавлено" />
- [guild.HasRight](/api/category/guild/function.guild.HasRight.md) - <Badge type="success" text="Добавлено" />
- [guild.HasStorage](/api/category/guild/function.guild.HasStorage.md) - <Badge type="success" text="Добавлено" />
- [guild.IsLeader](/api/category/guild/function.guild.IsLeader.md)
- [guild.RaiseFunds](/api/category/guild/function.guild.RaiseFunds.md)
- [guild.RequestOperationHistory](/api/category/guild/function.guild.RequestOperationHistory.md) - <Badge type="success" text="Добавлено" />
- [guild.RequestSelfOperationHistory](/api/category/guild/function.guild.RequestSelfOperationHistory.md) - <Badge type="success" text="Добавлено" />
- [guild.SetStorageActiveTab](/api/category/guild/function.guild.SetStorageActiveTab.md) - <Badge type="success" text="Добавлено" />
- [guild.SetStorageTabParams](/api/category/guild/function.guild.SetStorageTabParams.md) - <Badge type="success" text="Добавлено" />
- [itemLib.GetActivationInfo](/api/category/itemLib/function.itemLib.GetActivationInfo.md)
- [itemLib.GetAlternativePriceInfo](/api/category/itemLib/function.itemLib.GetAlternativePriceInfo.md)
- [itemLib.GetBindingInfo](/api/category/itemLib/function.itemLib.GetBindingInfo.md)
- [itemLib.GetBundle](/api/category/itemLib/function.itemLib.GetBundle.md)
- [itemLib.GetCategorySysName](/api/category/itemLib/function.itemLib.GetCategorySysName.md) - <Badge type="success" text="Добавлено" />
- [itemLib.GetCountInfo](/api/category/itemLib/function.itemLib.GetCountInfo.md)
- [itemLib.GetCraftInfo](/api/category/itemLib/function.itemLib.GetCraftInfo.md)
- [itemLib.GetDescription](/api/category/itemLib/function.itemLib.GetDescription.md) - <Badge type="success" text="Добавлено" />
- [itemLib.GetExchangeInfo](/api/category/itemLib/function.itemLib.GetExchangeInfo.md)
- [itemLib.GetIcon](/api/category/itemLib/function.itemLib.GetIcon.md) - <Badge type="success" text="Добавлено" />
- [itemLib.GetLevel](/api/category/itemLib/function.itemLib.GetLevel.md)
- [itemLib.GetMetaInfo](/api/category/itemLib/function.itemLib.GetMetaInfo.md)
- [itemLib.GetPriceInfo](/api/category/itemLib/function.itemLib.GetPriceInfo.md)
- [itemLib.GetQuality](/api/category/itemLib/function.itemLib.GetQuality.md)
- [itemLib.GetRequiredLevel](/api/category/itemLib/function.itemLib.GetRequiredLevel.md) - <Badge type="success" text="Добавлено" />
- [itemLib.GetSlotFullInfo](/api/category/itemLib/function.itemLib.GetSlotFullInfo.md) - <Badge type="success" text="Добавлено" />
- [itemLib.GetStackInfo](/api/category/itemLib/function.itemLib.GetStackInfo.md)
- [itemLib.GetSysName](/api/category/itemLib/function.itemLib.GetSysName.md) - <Badge type="success" text="Добавлено" />
- [itemLib.IsGuildItem](/api/category/itemLib/function.itemLib.IsGuildItem.md) - <Badge type="success" text="Добавлено" />
- [itemLib.IsNeedCheckPredicates](/api/category/itemLib/function.itemLib.IsNeedCheckPredicates.md) - <Badge type="success" text="Добавлено" />
- [itemLib.IsRitual](/api/category/itemLib/function.itemLib.IsRitual.md) - <Badge type="success" text="Добавлено" />
- [itemLib.IsShowOnlyIconInLink](/api/category/itemLib/function.itemLib.IsShowOnlyIconInLink.md) - <Badge type="success" text="Добавлено" />
- [lfgLib.GetDestinationTimers](/api/category/lfgLib/function.lfgLib.GetDestinationTimers.md)
- [lfgLib.GetDestinationVisits](/api/category/lfgLib/function.lfgLib.GetDestinationVisits.md)
- [lfgLib.IsFreePass](/api/category/lfgLib/function.lfgLib.IsFreePass.md) - <Badge type="warning" text="Устарело" />
- [lfgLib.IsRoleAvailable](/api/category/lfgLib/function.lfgLib.IsRoleAvailable.md)
- [mailBox.RequestMailGroupOperation](/api/category/mailBox/function.mailBox.RequestMailGroupOperation.md)
- [matchMaking.GetAutoDepartTime](/api/category/matchMaking/function.matchMaking.GetAutoDepartTime.md)
- [matchMaking.GetCurrentBattleInfo](/api/category/matchMaking/function.matchMaking.GetCurrentBattleInfo.md)
- [matchMaking.GetEventCategories](/api/category/matchMaking/function.matchMaking.GetEventCategories.md)
- [matchMaking.GetEventInfo](/api/category/matchMaking/function.matchMaking.GetEventInfo.md)
- [matchMaking.GetEvents](/api/category/matchMaking/function.matchMaking.GetEvents.md)
- [matchMaking.GetEventsByCategory](/api/category/matchMaking/function.matchMaking.GetEventsByCategory.md)
- [matchMaking.GetMembersRoles](/api/category/matchMaking/function.matchMaking.GetMembersRoles.md)
- [matchMaking.GetRatingPvPScoreByUnitId](/api/category/matchMaking/function.matchMaking.GetRatingPvPScoreByUnitId.md)
- [matchMaking.IsFreePass](/api/category/matchMaking/function.matchMaking.IsFreePass.md) - <Badge type="warning" text="Устарело" />
- [matchMaking.LeaveInstancedEventQueue](/api/category/matchMaking/function.matchMaking.LeaveInstancedEventQueue.md)
- [matchMaking.LeaveInstancedEventQueueById](/api/category/matchMaking/function.matchMaking.LeaveInstancedEventQueueById.md) - <Badge type="warning" text="Устарело" />
- [mount.GetSelectedTalents](/api/category/mount/function.mount.GetSelectedTalents.md)
- [mount.SelectTalents](/api/category/mount/function.mount.SelectTalents.md)
- [object.GetBuffInfo](/api/category/object/function.object.GetBuffInfo.md)
- [object.GetDiminishingState](/api/category/object/function.object.GetDiminishingState.md) - <Badge type="warning" text="Устарело" />
- [object.GetInteractorInfo](/api/category/object/function.object.GetInteractorInfo.md)
- [object.IsInteractable](/api/category/object/function.object.IsInteractable.md) - <Badge type="success" text="Добавлено" />
- [object.IsPet](/api/category/object/function.object.IsPet.md) - <Badge type="success" text="Добавлено" />
- [object.StartCheckDiminishing](/api/category/object/deprecated.function.object.StartCheckDiminishing.md) - <Badge type="warning" text="Устарело" />
- [remort.ChooseSharedAbilities](/api/category/remort/function.remort.ChooseSharedAbilities.md)
- [remort.GetAbilitiesForSharing](/api/category/remort/function.remort.GetAbilitiesForSharing.md)
- [remort.GetRemortsList](/api/category/remort/function.remort.GetRemortsList.md)
- [remort.SwitchRemort](/api/category/remort/function.remort.SwitchRemort.md)
- [soulProgressLib.SelectSoulTalents](/api/category/soulProgressLib/function.soulProgressLib.SelectSoulTalents.md)
- [unit.GetPlayerRegalia](/api/category/unit/function.unit.GetPlayerRegalia.md) - <Badge type="success" text="Добавлено" />
- [unit.GetPlayerShardName](/api/category/unit/function.unit.GetPlayerShardName.md)
- [unit.GetPlayerTitle](/api/category/unit/function.unit.GetPlayerTitle.md) - <Badge type="info" text="Удалено" />
- [unit.GetPlayerTitles](/api/category/unit/function.unit.GetPlayerTitles.md) - <Badge type="info" text="Удалено" />
- [unit.IsPet](/api/category/unit/function.unit.IsPet.md) - <Badge type="warning" text="Устарело" />
- [unit.IsPlayerSameShard](/api/category/unit/function.unit.IsPlayerSameShard.md) - <Badge type="success" text="Добавлено" />
- [unit.Select](/api/category/unit/function.unit.Select.md)
- [unit.SetPlayerTitle](/api/category/unit/function.unit.SetPlayerTitle.md) - <Badge type="info" text="Удалено" />
- [userMods.GetResourcePersistentId](/api/category/userMods/function.userMods.GetResourcePersistentId.md) - <Badge type="warning" text="Устарело" />

---

Методы:

- [ResourceId:GetIntId](/api/category/ResourceId/method.GetIntId.md) - <Badge type="success" text="Добавлено" />
- [Widget:Reposition](/api/category/widget/Widget/method.Reposition.md) - <Badge type="success" text="Добавлено" />
- [Widget:AddChild](/api/category/widget/Widget/method.AddChild.md)
- [Widget:CreateChildByDesc](/api/category/widget/Widget/method.CreateChildByDesc.md)
- [Widget:DestroyWidget](/api/category/widget/Widget/method.DestroyWidget.md)
- [Widget:GetPlacementPlain](/api/category/widget/Widget/method.GetPlacementPlain.md)
- [Widget:GetRealRect](/api/category/widget/Widget/method.GetRealRect.md)
- [Widget:GetSmartPlacementPlain](/api/category/widget/Widget/method.GetSmartPlacementPlain.md)
- [Widget:SetPlacementPlain](/api/category/widget/Widget/method.SetPlacementPlain.md)
- [Widget:SetSmartPlacementPlain](/api/category/widget/Widget/method.SetSmartPlacementPlain.md)

---

Константы:

- [GUILD_MEMBER_RIGHT](/api/constants/constants.GUILD_MEMBER_RIGHT.md)
- [ITEM_CONT](/api/constants/constants.ITEM_CONT.md)
- [VAL_OBJ_TYPE_](/api/constants/constants.VAL_OBJ_TYPE_.md)

---

Перечисления:

- [ENUM_DamageSource](/api/enums/enums.ENUM_DamageSource.md) - <Badge type="success" text="Добавлено" />
- [ENUM_GuildFinderSortColumn](/api/enums/enums.ENUM_GuildFinderSortColumn.md) - <Badge type="success" text="Добавлено" />
- [ENUM_GuildFocus](/api/enums/enums.ENUM_GuildFocus.md) - <Badge type="success" text="Добавлено" />
- [ENUM_GuildHistoryType](/api/enums/enums.ENUM_GuildHistoryType.md) - <Badge type="success" text="Добавлено" />
- [ENUM_GuildPlayStyle](/api/enums/enums.ENUM_GuildPlayStyle.md) - <Badge type="success" text="Добавлено" />
- [ENUM_GuildRecruitmentMode](/api/enums/enums.ENUM_GuildRecruitmentMode.md) - <Badge type="success" text="Добавлено" />
- [ENUM_PLAYER_REGALIA](/api/enums/enums.ENUM_PLAYER_REGALIA.md) - <Badge type="success" text="Добавлено" />
- [ENUM_GuildItemsHistoryOrder](/api/enums/enums.ENUM_GuildItemsHistoryOrder.md)
- [ENUM_GuildItemOperationType](/api/enums/enums.ENUM_GuildItemOperationType.md) - <Badge type="success" text="Добавлено" />
- [ENUM_LFGRole](/api/enums/enums.ENUM_LFGRole.md)
- [ENUM_MoneyChangeReason](/api/enums/enums.ENUM_MoneyChangeReason.md)
- [ENUM_RatingArenaType](/api/enums/enums.ENUM_RatingArenaType.md)

---

События:

- [EVENT_AUCTION_CHANGED](/api/events/events.EVENT_AUCTION_.md#event-auction-changed) - <Badge type="success" text="Добавлено [12.12]" />
- [EVENT_AVATAR_WARRIOR_COMBAT_ADVANTAGE_CHANGED](/api/events/events.EVENT_AVATAR_.md#event-avatar-warrior-combat-advantage-changed) - <Badge type="info" text="Удалено" />
- [EVENT_CHECKROOM_ITEM_ADDED](/api/events/events.EVENT_CHECKROOM_.md#event-checkroom-item-added)
- [EVENT_DEVICE_](/api/events/events.EVENT_DEVICE_.md)
    - `EVENT_DEVICE_DAMAGE_RECEIVED`
    - `EVENT_DEVICE_DAMAGE_RECEIVED_UPDATE` - <Badge type="success" text="Добавлено" />
    - `EVENT_DEVICE_HEAL_RECEIVED` - <Badge type="success" text="Добавлено" />
    - `EVENT_DEVICE_HEAL_RECEIVED_UPDATE` - <Badge type="success" text="Добавлено" />
- [EVENT_GUILD_](/api/events/events.EVENT_GUILD_.md)
    - `EVENT_GUILD_AVATAR_HISTORY` - <Badge type="info" text="Удалено" />
    - `EVENT_GUILD_OPERATION_HISTORY_READY`
    - `EVENT_GUILD_SELF_OPERATION_HISTORY_READY`
- [EVENT_HEALING_RECEIVED](/api/events/events.EVENT_HEALING_.md) - <Badge type="info" text="Удалено" />
- [EVENT_OBJECT_](/api/events/events.EVENT_OBJECT_.md)
    - `EVENT_OBJECT_BUFF_ADDED`
    - `EVENT_OBJECT_BUFF_CHANGED`
    - `EVENT_OBJECT_BUFF_REMOVED`
    - `EVENT_OBJECT_BUFFS_CHANGED` - <Badge type="warning" text="Устарело" />
    - `EVENT_OBJECT_DIMINISHING_CHANGED` - <Badge type="warning" text="Устарело" />
    - `EVENT_OBJECT_DIMINISHING_GROUP_CHANGED` - <Badge type="warning" text="Устарело" />
- [EVENT_PLAYER_](/api/events/events.EVENT_PLAYER_.md)
    - `EVENT_PLAYER_REGALIA_LIST_CHANGED` - <Badge type="success" text="Добавлено" />
    - `EVENT_PLAYER_REGALIA_CHANGED` - <Badge type="success" text="Добавлено" />
    - `EVENT_PLAYER_TITLE_CHANGED` - <Badge type="info" text="Удалено" />
    - `EVENT_PLAYER_TITLES_CHANGED` - <Badge type="info" text="Удалено" />
- [EVENT_UNIT_](/api/events/events.EVENT_UNIT_.md)
    - `EVENT_UNIT_DAMAGE_RECEIVED`
    - `EVENT_UNIT_DAMAGE_RECEIVED_UPDATE` - <Badge type="success" text="Добавлено" />
    - `EVENT_UNIT_HEAL_RECEIVED` - <Badge type="success" text="Добавлено" />
    - `EVENT_UNIT_HEAL_RECEIVED_UPDATE` - <Badge type="success" text="Добавлено" />

---

Типы:

- [AuctionId](/api/types/AuctionId.md) - <Badge type="success" text="Добавлено" />
- [BannerId](/api/types/BannerId.md) - <Badge type="success" text="Добавлено" />
- [FactoryCache](/api/types/FactoryCache.md)
- [GuildFlagId](/api/types/GuildFlagId.md) - <Badge type="success" text="Добавлено" />
- [GuildRankId](/api/types/GuildRankId.md) - <Badge type="success" text="Добавлено" />
- [NavigationLinkId](/api/types/NavigationLinkId.md) - <Badge type="success" text="Добавлено" />
- [PortraitId](/api/types/PortraitId.md) - <Badge type="success" text="Добавлено" />
- [RequirementsTable](/api/types/RequirementsTable.md)
- [ResourceId](/api/types/ResourceId.md)
- [TitleId](/api/types/TitleId.md) - <Badge type="success" text="Добавлено" />
- [WidgetPlacementLua](/api/types/WidgetPlacementLua.md)
- [WidgetPlacementXY](/api/types/WidgetPlacementXY.md)


:::

::::

## 18.0.0

<!--@include: @/changelog/18.0.0.md#basic-usage-->