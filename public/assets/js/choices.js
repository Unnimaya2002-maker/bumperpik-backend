(function () {
  "use strict";

  /* default multi select */
  const defaultMulti = document.querySelector('#choices-multiple-default');
  if (defaultMulti) {
    new Choices(defaultMulti, { allowSearch: false }).setValue(['Choice 2', 'Choice 3']);
  }

  /* multi select with remove button */
  const multiRemove = document.querySelector('#choices-multiple-remove-button');
  if (multiRemove) {
    new Choices(multiRemove, {
      allowHTML: true,
      removeItemButton: true,
    });
  }

  /* multi select with option groups */
  const multiGroups = document.getElementById('choices-multiple-groups');
  if (multiGroups) {
    new Choices(multiGroups, { allowHTML: true });
  }

  /* email address only */
  const emailFilter = document.querySelector('#choices-text-email-filter');
  if (emailFilter) {
    new Choices(emailFilter, {
      allowHTML: true,
      editItems: true,
      addItemFilter: function (value) {
        if (!value) {
          return false;
        }
        const regex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        const expression = new RegExp(regex.source, 'i');
        return expression.test(value);
      },
    }).setValue(['abc@hotmail.com']);
  }

  /* passing through values */
  const presetVals = document.querySelector('#choices-text-preset-values');
  if (presetVals) {
    new Choices(presetVals, {
      allowHTML: true,
      items: [
        'one',
        {
          value: 'two',
          label: 'two',
          customProperties: {
            description: 'Numbers are infinite',
          },
        },
      ],
    });
  }

  /* options added via config with no search */
  const noSearch = document.querySelector('#choices-single-no-search');
  if (noSearch) {
    new Choices(noSearch, {
      allowHTML: true,
      searchEnabled: false,
      removeItemButton: true,
      choices: [
        { value: 'One', label: 'Label One' },
        { value: 'Two', label: 'Label Two' },
        { value: 'Three', label: 'Label Three' },
      ],
    }).setChoices(
      [
        { value: 'Four', label: 'Label Four' },
        { value: 'Five', label: 'Label Five' },
        { value: 'Six', label: 'Label Six', selected: true },
      ],
      'value',
      'label',
      false
    );
  }

  /* passing unique values */
  const uniqueVals = document.querySelector('#choices-text-unique-values');
  if (uniqueVals) {
    new Choices(uniqueVals, {
      allowHTML: true,
      paste: false,
      duplicateItemsAllowed: false,
      editItems: true,
    });
  }

})();