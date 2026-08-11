# Database

`dfsms.sql` contains the legacy development schema and sample data used by the current application.

Import it into a local MySQL database named `dfsms`:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS dfsms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
C:\xampp\mysql\bin\mysql.exe -u root dfsms < database\dfsms.sql
```

Do not import the sample administrator credentials into a public production environment without immediately replacing them.
