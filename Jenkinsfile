def shouldDeploy() {
    // Stage Build/Push/Deploy/Smoke jalan di main, atau saat sedang simulasi kegagalan
    return (env.GIT_BRANCH == 'origin/main' || env.GIT_BRANCH == 'main') || params.SIMULATE_FAILURE != 'NONE'
}

pipeline {
    agent any

    options {
        timestamps()
        disableConcurrentBuilds()
    }

    triggers {
        githubPush()
    }

    environment {
        DOCKERHUB_USER  = 'dockerhad'
        IMAGE_NAME      = "${DOCKERHUB_USER}/parkirpintar"
        IMAGE_TAG       = "${BUILD_NUMBER}"
        CONTAINER_NAME  = 'parkirpintar-app'
        APP_PORT        = '8081'
        DOCKERHUB_CRED  = 'dockerhub-credentials'
        ENV_FILE_CRED   = 'parkirpintar-env'
        TEST_DB_CRED      = 'parkirpintar-test-db'
        TEST_DB_CONTAINER = 'parkirpintar-test-db'
        TEST_NET          = 'parkirpintar-test-net'
        APP_DB_CRED       = 'parkirpintar-db'
        APP_DB_CONTAINER  = 'parkirpintar-db'
        APP_DB_NAME       = 'parkirpintar'
        APP_NET           = 'parkirpintar-net'
        SIMULATE_FAIL   = "${params.SIMULATE_FAILURE == 'TEST' ? 'true' : 'false'}"
        DOCKERFILE_NAME = "${params.SIMULATE_FAILURE == 'BUILD' ? 'Dockerfile.rusak' : 'Dockerfile'}"
        PUSH_REPO       = "${params.SIMULATE_FAILURE == 'PUSH' ? 'dockerhad/parkirpintar-salah' : 'dockerhad/parkirpintar'}"
        MIGRATE_DB      = "${params.SIMULATE_FAILURE == 'DEPLOY' ? 'koneksi_tidak_ada' : 'mysql'}"
        HEALTH_PATH     = "${params.SIMULATE_FAILURE == 'SMOKE' ? '/health-rusak' : '/health'}"
    }

    stages {
        stage('Checkout') {
            steps {
                echo 'Mengambil source code dari GitHub'
                checkout scm
                bat 'if not exist Dockerfile exit /b 1'
            }
        }

        stage('Test') {
            steps {
                echo 'Menjalankan unit test (output JUnit XML) dengan MySQL sementara'
                retry(3) {
                    bat 'docker pull mysql:8.0'
                    bat 'docker pull php:8.4-cli'
                    bat 'docker pull composer:2'
                }
                withCredentials([usernamePassword(credentialsId: env.TEST_DB_CRED,
                                                usernameVariable: 'TEST_DB_USER',
                                                passwordVariable: 'TEST_DB_PASS')]) 
                                                
                                                {
                    bat '''
                        if not exist build\\test-results mkdir build\\test-results
                        docker rm -f %TEST_DB_CONTAINER% 2>nul
                        docker network rm %TEST_NET% 2>nul
                        docker network create %TEST_NET%
                        docker run -d --name %TEST_DB_CONTAINER% --network %TEST_NET% -e MYSQL_RANDOM_ROOT_PASSWORD=yes -e MYSQL_DATABASE=parkirpintar_test -e MYSQL_USER=%TEST_DB_USER% -e MYSQL_PASSWORD=%TEST_DB_PASS% mysql:8.0
                    '''
                    script {
                        def ready = false
                        for (int i = 0; i < 30 && !ready; i++) {
                            def rc = bat(returnStatus: true,
                                        script: '@docker exec %TEST_DB_CONTAINER% mysql -h127.0.0.1 -u%TEST_DB_USER% -p%TEST_DB_PASS% parkirpintar_test -e "SELECT 1" >nul 2>&1')
                            ready = (rc == 0)
                            if (!ready) { sleep 3 }
                        }
                        if (!ready) { error 'MySQL test tidak siap' }
                    }
                    bat '''
                        docker run --rm --dns 8.8.8.8 --dns 1.1.1.1 -v "%WORKSPACE%":/app -w /app composer:2 install --no-interaction --prefer-dist --no-progress --no-scripts --ignore-platform-reqs
                        docker run --rm --dns 8.8.8.8 --dns 1.1.1.1 --network %TEST_NET% -v "%WORKSPACE%":/app -w /app -e DB_HOST=%TEST_DB_CONTAINER% -e DB_PORT=3306 -e DB_USERNAME=%TEST_DB_USER% -e DB_PASSWORD=%TEST_DB_PASS% php:8.4-cli sh -c "apt-get update -qq && apt-get install -y -qq libzip-dev >/dev/null && docker-php-ext-install -j2 pdo_mysql zip bcmath >/dev/null && php artisan package:discover --ansi && export APP_KEY=$(php artisan key:generate --show) && vendor/bin/phpunit --log-junit build/test-results/junit.xml"
                    '''
                }
            }
        }

        stage('Build Image') {
            steps {
                echo "Building image ${IMAGE_NAME}:${IMAGE_TAG}"
                bat 'docker build -t %IMAGE_NAME%:%IMAGE_TAG% -t %IMAGE_NAME%:latest .'
            }
        }

        stage('Push Image') {
            steps {
                withCredentials([usernamePassword(credentialsId: env.DOCKERHUB_CRED,
                                                usernameVariable: 'DH_USER',
                                                passwordVariable: 'DH_PASS')]) {
                    bat '''
                        echo %DH_PASS%| docker login -u %DH_USER% --password-stdin
                        docker push %IMAGE_NAME%:%IMAGE_TAG%
                        docker push %IMAGE_NAME%:latest
                        docker logout
                    '''
                }
            }
        }

        stage('Deploy') {
            steps {
                withCredentials([
                    file(credentialsId: env.ENV_FILE_CRED, variable: 'ENV_FILE'),
                    usernamePassword(credentialsId: env.APP_DB_CRED,
                                    usernameVariable: 'APP_DB_USER',
                                    passwordVariable: 'APP_DB_PASS')
                ]) {
                    bat '''
                        docker network create %APP_NET% 2>nul
                        docker rm -f %APP_DB_CONTAINER% 2>nul
                        docker run -d --name %APP_DB_CONTAINER% --network %APP_NET% -v parkirpintar-db-data:/var/lib/mysql -e MYSQL_RANDOM_ROOT_PASSWORD=yes -e MYSQL_DATABASE=%APP_DB_NAME% -e MYSQL_USER=%APP_DB_USER% -e MYSQL_PASSWORD=%APP_DB_PASS% mysql:8.0
                        docker rm -f %CONTAINER_NAME% 2>nul
                        docker run -d --name %CONTAINER_NAME% --network %APP_NET% -p %APP_PORT%:80 --env-file "%ENV_FILE%" -e DB_HOST=%APP_DB_CONTAINER% -e DB_PORT=3306 -e DB_DATABASE=%APP_DB_NAME% -e DB_USERNAME=%APP_DB_USER% -e DB_PASSWORD=%APP_DB_PASS% %IMAGE_NAME%:%IMAGE_TAG%
                    '''
                    script {
                        def ready = false
                        for (int i = 0; i < 40 && !ready; i++) {
                            def rc = bat(returnStatus: true,
                                        script: '@docker exec %APP_DB_CONTAINER% mysql -h127.0.0.1 -u%APP_DB_USER% -p%APP_DB_PASS% %APP_DB_NAME% -e "SELECT 1" >nul 2>&1')
                            ready = (rc == 0)
                            if (!ready) { sleep 3 }
                        }
                        if (!ready) { error 'MySQL aplikasi tidak siap' }
                    }
                    bat 'docker exec %CONTAINER_NAME% php artisan migrate --force'
                }
            }
        }

        stage('Smoke Test') {
            steps {
                script {
                    def code = ''
                    for (int i = 0; i < 12; i++) {
                        code = bat(returnStdout: true,
                                    script: '@curl.exe -s -o NUL -w "%%{http_code}" http://localhost:%APP_PORT%/health || exit /b 0').trim()
                        echo "Percobaan ${i + 1}: /health -> '${code}'"
                        if (code == '200') { break }
                        sleep 5
                    }
                    if (code != '200') {
                        error "Smoke test gagal: /health mengembalikan '${code}', bukan 200"
                    }
                }
            }
        }
    }

    post {
        always {
            junit testResults: 'build/test-results/junit.xml', allowEmptyResults: true

            bat '''
                docker rm -f %TEST_DB_CONTAINER% 2>nul
                docker network rm %TEST_NET% 2>nul
                exit /b 0
            '''
            echo 'Pipeline execution selesai.'
        }
        success {
            echo "RINGKASAN: SUCCESS - build #${BUILD_NUMBER}, image ${IMAGE_NAME}:${IMAGE_TAG} dan :latest ter-deploy"
        }
        failure {
            echo "RINGKASAN: FAILURE - build #${BUILD_NUMBER} gagal, cek stage yang merah di log"
        }
    }
}