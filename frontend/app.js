var app = angular.module('app', []);

app.controller('SubscriberCtrl', function($scope, $http) {

  const API = 'http://127.0.0.1:8000/api';

  $scope.load = function() {
    $http.get(API + '/subscribers').then(res => {
      $scope.subscribers = res.data;
    });
  };

  $scope.save = function() {
    $http.post(API + '/subscribers', $scope.subscriber).then(() => {
      $scope.subscriber = {};
      $scope.load();
    });
  };

  $scope.sendEmails = function() {
    $http.post(API + '/send-mails').then(() => {
      alert('Correos enviados');
    });
  };

  $scope.load();
});
