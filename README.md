
# <img width="30" height="32" alt="image" src="https://github.com/user-attachments/assets/c3ebc8c5-9a0c-47c5-8a89-a764e9ddcb02" /> Bitrix-React Module
Модуль устанавливает компонент с шаблоном для [Bitrix](https://www.1c-bitrix.ru/) + [Vite + react-ts](https://stackblitz.com/edit/vitejs-vite-4fyhsuqn?file=index.html&terminal=dev)

<img width="40" height="40" alt="image" src="https://github.com/user-attachments/assets/5f01ef36-4c59-4dea-8381-64e542fd614d" />
<img width="40" height="40" alt="image" src="https://github.com/user-attachments/assets/f2bcf1e1-7701-43c1-a508-1edb4df8727f" />
<img width="40" height="40" alt="image" src="https://github.com/user-attachments/assets/3962ea0e-38e0-43ea-911f-fcd148f40ca1" />
<img width="40" height="40" alt="image" src="https://github.com/user-attachments/assets/9075e0e4-c070-48e8-8db0-8a935f5cf3a0" />
<img width="40" height="40" alt="image" src="https://github.com/user-attachments/assets/49cfdcef-5ff8-4bb4-8a63-804118e9871a" />
<img width="40" height="40" alt="image" src="https://github.com/user-attachments/assets/4fbe36bd-1621-4f1b-b21a-21ffbf0eeb54" />

<br/>

## <img width="30" height="32" alt="image" src="https://github.com/user-attachments/assets/9ad2b781-161f-4200-a36f-6a2512bbce83" /> Добавление компонента на страницу
> [!IMPORTANT]
> **Это только шаблон с базовой реализацией ендпоинтов через контроллеры в экосистеме битрикс**

> <img width="600" height="600" alt="image" src="https://github.com/user-attachments/assets/84aba4a8-1d1d-465f-ae68-105979a0466f" />

<br/>

## <img width="30" height="32" alt="image" src="https://github.com/user-attachments/assets/84802e18-f3f1-454d-ba5b-9f189457d080" /> Превью компонента
> [!TIP]
> **Можно использовать любой Vite шаблон**

> <img width="600" height="400" alt="image" src="https://github.com/user-attachments/assets/677e2fb8-3542-4ff5-b7af-15145ec2401e" />
Компонент уже содержит в себе базовый шаблон `Vite + react-ts` с вызовом метода getData

<br/>

## <img width="30" height="32" alt="image" src="https://github.com/user-attachments/assets/51df6650-49c2-4fd9-93a7-faa24415de3b" /> Структура папок
```
/local/modules/my.breact/
│   .settings.php
├───install/
│   │   index.php
│   │   version.php
|   |
│   ├───components/       // Bitrix компонент
│   │   └───my/
│   │       └───my.breact/
│   │           │   .description.php
│   │           │   class.php
│   │           └───templates/
│   │               └───.default/
│   │                   │   template.php
│   │                   └───dist/
│   │                       │   bundle.js
│   │                       │   main.css
│   │                       │   vite.svg
│   │                       └───assets/
│   │                           └───images/
│   │                                   react.svg
|   |
│   └───react.component/    // React компонент
│       ├───public/
│       │       vite.svg
│       ├───services/
│       │       api.ts
│       └───src/
│           │   App.css
│           │   App.tsx
│           │   index.css
│           │   main.tsx
│           └───assets/
│               └───images/
│                       react.svg
|
└───lib/
    ├───controller/
    │       api.php
    │
    └───Services/
            LikeService.php
```
