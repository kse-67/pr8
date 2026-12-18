const { WebSocketServer } = require('ws');
const server = new WebSocketServer({ port: 8080 });

server.on('connection', socket => {
  socket.send('Соединение установлено');
  socket.on('message', message => {
    for (const client of server.clients) {
      if (client.readyState === 1) client.send(message.toString());
    }
  });
});

console.log('ws://127.0.0.1:8080');