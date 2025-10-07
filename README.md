## Technical assignment

Create a CRUD system with authentication for administrators, where we can add clients,
and add expenses/earnings to the clients, with the ability to see a report with balance and movements.

## Setup

Note: The commands below are to be executed from the root directory of the project from a terminal. 
The commands with $ prefix need to be executed from the container.

### 1. Add `hosts` record
To configure your hosts file, refer to this guide:  
[How to Edit the Hosts File on macOS](https://phoenixnap.com/kb/mac-hosts-file)

127.0.0.1 th-test.test

### 2. Initialize Docker container
Start the Docker container using the following command:

```
docker compose up --build -d
```

Notes:
- The `-d` option is used to run the container in the background.
- The `--build` option is used to rebuild the container if it already exists.

### 3. .env file

Copy the `.env.example` file to `.env` file 

### 4. Connect to the Docker container
Once the container is running, connect to it with:

```
docker exec -it th-test.php /bin/bash
```

### 5. Database setup

```
$ chmod +x db.sh
$ ./db.sh
```

### 6. Install dependencies inside the container
Run the following command to install project dependencies:

```
$ composer install
$ pnpm install
```

### 6. Run app

```
$ pnpm run dev
```

Note: this will generate public resources (eg: css, js)

## Notes

- There is a default user created as email `admin@example.com` and password: `Test123!`
- Only admin users can add admin users
