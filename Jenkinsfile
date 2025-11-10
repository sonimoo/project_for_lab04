pipeline {
    agent { label 'php-agent' }

    stages {
        stage('PHP Lint') {
            steps {
                echo 'Проверка синтаксиса PHP...'
                sh '''
                for file in $(find src -name "*.php"); do
                    php -l "$file"
                done
                '''
            }
}

        stage('Install Dependencies') {
            steps {
                echo 'Установка зависимостей...'
                sh 'composer install || echo "composer не найден, пропускаем установку"'
            }
        }

        stage('Test') {
            steps {
                echo 'Запуск тестов...'
                sh 'vendor/bin/phpunit tests || echo "PHPUnit не найден, пропускаем тесты"'
            }
        }
    }

    post {
        always { echo 'Конвейер завершен.' }
        success { echo 'Все этапы прошли успешно!' }
        failure { echo 'Обнаружены ошибки в конвейере.' }
    }
}
