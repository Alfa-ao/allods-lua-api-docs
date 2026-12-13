---
description: WidgetControl3D
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetControl3D>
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
    <Reactions3D><!-- Опционально. Reactions3D -->
        <leftMouseDblClick></leftMouseDblClick><!-- Опционально. 
            string - Двойной клик левой кнопки -->
        <leftMouseDown></leftMouseDown><!-- Опционально. 
            string - Нажатие левой кнопки -->
        <leftMouseUp></leftMouseUp><!-- Опционально. 
            string - Отпускание левой кнопки -->
        <pointingChanged></pointingChanged><!-- Опционально. 
            string - Уведомление о наведении курсора, смена наведения -->
        <rightMouseDblClick></rightMouseDblClick><!-- Опционально. 
            string - Двойной клик правой кнопки -->
        <rightMouseDown></rightMouseDown><!-- Опционально. 
            string - Нажатие правой кнопки -->
        <rightMouseUp></rightMouseUp><!-- Опционально. 
            string - Отпускание правой кнопки -->
        <selfMousePosChanged></selfMousePosChanged><!-- Опционально. 
            string - Изменение позиции курсора над самим контролом -->
    </Reactions3D>
    <sceneClearColor>false</sceneClearColor><!-- Опционально. 
        boolean - use black (true) or transparent (false) background -->
</WidgetControl3D>
```