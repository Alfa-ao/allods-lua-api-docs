---
description: WidgetDiscreteSlider
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetDiscreteSlider>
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
    <moveArrangement>WIDGETS_ARRANGEMENT_T2B</moveArrangement><!-- Опционально. 
    enum WidgetsArrangement - Направления перемещения.
    По умолчанию: WIDGETS_ARRANGEMENT_T2B
    Значения:
        WIDGETS_ARRANGEMENT_T2B - сверху вниз
        WIDGETS_ARRANGEMENT_L2R - слева направо
        WIDGETS_ARRANGEMENT_B2T - снизу вверх
        WIDGETS_ARRANGEMENT_R2L - справа налево -->
    <reactionChanged></reactionChanged><!-- Опционально. 
    string - Реакция на изменение положение ползунка (исключая прямое задание его позиции) -->
    <sliderButton href="WidgetButton.(WidgetButton).xdb" /><!-- Опционально. 
    WidgetButton - Ползунок -->
    <stepsCount>0</stepsCount><!-- Опционально. 
    number (integer) - Количество дискретных позиций -->
</WidgetDiscreteSlider>
```