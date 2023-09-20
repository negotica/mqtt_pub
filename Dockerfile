FROM node:16.16-alpine

ARG NODE_ENV=production

COPY index.js package*.json ./

RUN npm install --omit=dev --omit=optional

EXPOSE 6788

CMD ["node", "index.js"]
