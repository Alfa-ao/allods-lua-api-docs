---
description: WidgetEditLine
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetEditLine>
<!--@include: @/guides/ResourceSystem/segments/Name.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Header.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Priority.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Children.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/WidgetLayer.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/UISingleTexture.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/WidgetPlacementXY.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/WidgetSoundBase.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Visible.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Enabled.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/TabOrder.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/TransparentInput.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/PickChildrenOnly.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/IgnoreDblClick.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/fade.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/clipContent.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/forceWheel.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/reactionOnPointing.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/reactionWheelDown.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/reactionWheelUp.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/bindSections.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/WidgetTextStyle.md#basic-usage-->
    <Cursor1Layer href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Обязательно. 
        WidgetLayer - Слой для показа курсора в состоянии 1 -->
    <Cursor2Layer href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Обязательно. 
        WidgetLayer - Слой для показа курсора в состоянии 2 -->
    <CursorChangeTimeMs>500</CursorChangeTimeMs><!-- Опционально. 
        number (integer) - время переключения состояний курсора в миллисекундах. 
        По умолчанию: 500 -->
    <CursorWidth>2</CursorWidth><!-- Опционально. 
        number (integer) - ширина курсора. 
        По умолчанию: 2 -->
    <ReactionChanged></ReactionChanged><!-- Опционально. 
        string - в поле ввода изменилось значение -->
    <ReactionEsc></ReactionEsc><!-- Опционально. string - нажатие Esc -->
    <canPaste>true</canPaste><!-- Опционально. boolean - Можно ли вставлять из буфера обмена. 
        По умолчанию: true -->
    <filterAlias></filterAlias><!-- Опционально. 
        string - название фильтра разрешающего только буквы, перечисленные в нём. 
        Значения: "RUSSIAN", "NUMBERS", "INTEGER". -->
    <globalClassName></globalClassName><!-- Обязательно. 
        string - Стиль оформления основного текста (один из Name в WidgetCss) -->
    <maxSymbolsCount>-1</maxSymbolsCount><!-- Опционально. 
        number (integer) - максимальное количество символов в строке. 
        По умолчанию: -1 - количество не ограниченно -->
    <placeholder href="WidgetPanel.(WidgetPanel).xdb" /><!-- Опционально. 
        Widget - Заменяющий текст -->
    <reactionCapsLock>reaction_caps_lock</reactionCapsLock><!-- Опционально. 
        string - реакция на смену состояния клавиши Caps Lock 
            (поле реакции active состояние CapsLock (true - включен, false - выключен) ) -->
    <reactionFocusChanged></reactionFocusChanged><!-- Опционально. 
        string - изменился фокус (поле реакции active = true - появился, false - исчез) -->
    <reactionPaste></reactionPaste><!-- Опционально. 
        string - был вставлен текст, 
            в случае canPaste == false можно оповестить о невозможности вставки текста -->
    <selectionClassName></selectionClassName><!-- Обязательно. 
        string - Стиль оформления текста выделения (один из Name в WidgetCss) -->
    <selectionLayer href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Обязательно. 
        WidgetLayer - Слой для отрисовки подложки выделения -->
    <ReactionEnter></ReactionEnter><!-- Опционально. string - нажатие Enter -->
    <reactionDown></reactionDown><!-- Опционально. string - нажата клавиша на клавиатуре -->
    <reactionUp></reactionUp><!-- Опционально. string - отпущена клавиша на клавиатуре -->
    <isPassword>false</isPassword><!-- Опционально. (HELP)
        boolean - если true, то в строке ввода находится секретная информация и текст выводится в виде звездочек. 
        По умолчанию: false -->
</WidgetEditLine>
```