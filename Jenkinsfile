pipeline {
    agent { label 'php-agent' }

    stages {
        stage('Install Dependencies') {
            steps {
                echo 'Установка зависимостей...'
                bat 'composer install'
            }
        }

        stage('Test') {
            steps {
                echo 'Запуск тестов...'
                bat 'vendor\\bin\\phpunit tests'
            }
        }
    }

    post {
        always { echo 'Конвейер завершен.' }
        success { echo 'Все этапы прошли успешно!' }
        failure { echo 'Обнаружены ошибки в конвейере.' }
    }
}
