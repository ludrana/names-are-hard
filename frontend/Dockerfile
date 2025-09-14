FROM node:24-alpine

WORKDIR /usr/app

COPY ./ ./

RUN npm install --force --loglevel verbose

CMD ["npx", "vite", "--host", "0.0.0.0"]
