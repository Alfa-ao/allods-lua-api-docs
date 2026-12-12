```xml
<!-- #region basic-usage -->
    <textureMask href="UISingleTexture.(UISingleTexture).xdb" /><!-- 
    Опционально. UISingleTexture - Текстура с альфой. 
    Используется для задания маски, по которой будет обрезана 
    основная текстура данного контрола и всех его детей -->
    <pickMask href="UISingleTexture.(UISingleTexture).xdb" /><!-- 
    Опционально. UISingleTexture - Черно-белая текстура (по степеням 2) 
    для задания активной (белые пиксели) области для кликов мышью. 
    Нужно вручную выставлять mipSW = 0 при экспорте - пока не будет 
    сделана поддержка в редакторе. -->
<!-- #endregion basic-usage -->
```