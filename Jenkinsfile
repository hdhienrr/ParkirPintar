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
        DOCKERHUB_USER  = 'dockerhub'
        IMAGE_NAME      = "${DOCKERHUB_USER}/parkirpintar"
        IMAGE_TAG       = "${BUILD_NUMBER}"
        CONTAINER_NAME  = 'parkirpintar-app'
        APP_PORT        = '8081'
        // ID credential di Jenkins (isi token/password di Jenkins, bukan di sini)
        DOCKERHUB_CRED  = 'dockerhub-credentials'
        ENV_FILE_CRED   = 'parkirpintar-env'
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
                echo 'Menjalankan unit test (output JUnit XML)'
                bat '''
                    if not exist build\\test-results mkdir build\\test-results
                    docker run --rm -v "%WORKSPACE%":/app -w /app composer:2 sh -c "composer install --no-interaction --prefer-dist --no-progress && cp -n .env.example .env && php artisan key:generate && vendor/bin/phpunit --log-junit build/test-results/junit.xml"
                '''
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
                withCredentials([file(credentialsId: env.ENV_FILE_CRED, variable: 'ENV_FILE')]) {
                    bat '''
                        docker rm -f %CONTAINER_NAME% 2>nul
                        docker run -d --name %CONTAINER_NAME% -p %APP_PORT%:80 --env-file "%ENV_FILE%" %IMAGE_NAME%:%IMAGE_TAG%
                    '''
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