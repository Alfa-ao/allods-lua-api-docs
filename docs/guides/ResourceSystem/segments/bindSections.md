```xml
<!-- #region basic-usage -->
    <bindSections><!-- Опционально. BindSection[] - Блоки клавиатурных реакций -->
        <Item>
            <bindSection>mission_actions</bindSection><!-- 
                Служебное название идентификатора из секции настроек. 
                https://alfa-ao.github.io/allods-lua-api-docs/api/category/binding/function.binding.GetSections -->
			<bindedReactions>
				<Item>action_01</Item><!-- Идентификатор бинда данной секции. 
				    https://alfa-ao.github.io/allods-lua-api-docs/api/category/binding/function.binding.GetSection -->
			</bindedReactions>
        </Item>
    </bindSections>
<!-- #endregion basic-usage -->
```