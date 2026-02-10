# How to run this on your machine using docker

1. Clone the official docker image from moodle here : https://github.com/moodlehq/moodle-docker , in a folder *beside* this repo

```bash
cd ../
git clone https://github.com/moodlehq/moodle-docker.git
cd moodle-docker/
```

2. Make sure Docker desktop is running if you are on winows :)

3. Use the steps in the guide there to set this up, example in Git bash below, assuming you cloned the moddle-docker above *beside* this repo

```bash
export MOODLE_DOCKER_WWWROOT=$(pwd)/../Revamp-LMS/
export MOODLE_DOCKER_DB=mysql
export MOODLE_DOCKER_DB_VERSION=8
# Different than default, in case you already have a running Mysql ( most likely )
export MOODLE_DOCKER_DB_PORT=3318
# Default web port is 8000, but leaving it here to configure if you need to
export MOODLE_DOCKER_WEB_PORT=8008
export COMPOSE_PROJECT_NAME=Revamp_LMS

# Ensure customized config.php for the Docker containers is in place
cp config.docker-template.php $MOODLE_DOCKER_WWWROOT/config.php

# IMPORTANT:  Edit the config to match Prefix in DB if you had a dump , this is also mentioned in next step

# Start up containers
bin/moodle-docker-compose up -d

# Wait for DB to come up (important for oracle/mssql)
bin/moodle-docker-wait-for-db

# INFORMATION

# Shut down and destroy containers ( the command commented below )
# bin/moodle-docker-compose down

```

4. IMPORTANT : Edit `config.php` to change prefix to be `mdl_` instead of `m_` , example below

```php
$CFG->prefix    = 'mdl_';
```

4. Note from Readme above, DB user is `moodle` and pass is `m@0dl3ing`